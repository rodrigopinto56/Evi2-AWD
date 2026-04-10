<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderEvidence;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    

    public function index(Request $request)
    {
        $query = Order::with(['customer', 'createdBy'])
            ->orderByDesc('created_at');

        // Optional search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhereHas('customer', fn($c) => $c->where('name_or_company', 'like', "%{$s}%")
                                                        ->orWhere('customer_number', 'like', "%{$s}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('orders.index', compact('orders'));
    }

   
    public function archived()
    {
        $this->authorizeAdmin();

        $orders = Order::onlyTrashed()
            ->with(['customer', 'createdBy'])
            ->orderByDesc('deleted_at')
            ->paginate(20);

        return view('orders.archived', compact('orders'));
    }



    public function show(Order $order)
    {
        $order->load(['customer', 'createdBy', 'evidences.uploadedBy', 'statusHistories.changedBy']);
        return view('orders.show', compact('order'));
    }


    public function create()
    {
        $this->authorizeRole(['Admin', 'Sales']);
        $customers = Customer::orderBy('name_or_company')->get();
        return view('orders.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $this->authorizeRole(['Admin', 'Sales']);

        $request->validate([
            'invoice_number'   => 'required|string|max:30|unique:orders,invoice_number',
            'customer_id'      => 'required|exists:customers,id',
            'order_datetime'   => 'required|date',
            'delivery_address' => 'required|string',
            'notes'            => 'nullable|string',
        ]);

        Order::create([
            'invoice_number'     => $request->invoice_number,
            'customer_id'        => $request->customer_id,
            'created_by_user_id' => auth()->id(),
            'order_datetime'     => $request->order_datetime,
            'delivery_address'   => $request->delivery_address,
            'notes'              => $request->notes,
            'status'             => Order::STATUS_ORDERED,
        ]);

        return redirect()->route('orders.index')
                         ->with('success', 'Orden creada correctamente.');
    }


    public function edit(Order $order)
    {
        $this->authorizeRole(['Admin', 'Sales']);
        $customers = Customer::orderBy('name_or_company')->get();
        return view('orders.edit', compact('order', 'customers'));
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeRole(['Admin', 'Sales']);

        $request->validate([
            'invoice_number'   => 'required|string|max:30|unique:orders,invoice_number,' . $order->id,
            'customer_id'      => 'required|exists:customers,id',
            'order_datetime'   => 'required|date',
            'delivery_address' => 'required|string',
            'notes'            => 'nullable|string',
        ]);

        $order->update($request->only([
            'invoice_number', 'customer_id', 'order_datetime', 'delivery_address', 'notes',
        ]));

        return redirect()->route('orders.show', $order)
                         ->with('success', 'Orden actualizada.');
    }

    public function changeStatus(Request $request, Order $order)
    {
        $newStatus = $request->validate([
            'new_status' => 'required|string',
        ])['new_status'];

        // Enforce valid transition
        if (!$order->canTransitionTo($newStatus)) {
            return back()->withErrors(['new_status' => 'Transición de estado no permitida.']);
        }

        // Role restriction for each transition
        $user = auth()->user();
        $allowed = match ($newStatus) {
            Order::STATUS_IN_PROCESS => $user->isWarehouse() || $user->isAdmin(),
            Order::STATUS_IN_ROUTE   => $user->isWarehouse() || $user->isAdmin(),
            Order::STATUS_DELIVERED  => $user->isRoute()     || $user->isAdmin(),
            default                  => false,
        };

        if (!$allowed) {
            abort(403, 'No tienes permiso para este cambio de estado.');
        }

        $oldStatus = $order->status;

        $order->update(['status' => $newStatus]);

        // Record history
        OrderStatusHistory::create([
            'order_id'            => $order->id,
            'changed_by_user_id'  => $user->id,
            'old_status'          => $oldStatus,
            'new_status'          => $newStatus,
            'changed_at'          => now(),
        ]);

        return redirect()->route('orders.show', $order)
                         ->with('success', "Estado cambiado a {$newStatus}.");
    }

    public function uploadEvidence(Request $request, Order $order)
    {
        $user = auth()->user();
        if (!$user->isRoute() && !$user->isAdmin()) {
            abort(403, 'Solo el personal de Ruta puede subir evidencias.');
        }

        $request->validate([
            'photo'  => 'required|image|max:5120',
            'type'   => 'required|in:DELIVERY_EVIDENCE,LOADED_UNIT',
        ]);

        if (!in_array($order->status, [Order::STATUS_IN_ROUTE, Order::STATUS_DELIVERED])) {
            return back()->withErrors(['photo' => 'Solo se puede subir evidencia cuando la orden está EN RUTA o ENTREGADA.']);
        }

        $path = $request->file('photo')->store('evidences', 'public');

        OrderEvidence::create([
            'order_id'            => $order->id,
            'uploaded_by_user_id' => $user->id,
            'type'                => $request->type,
            'photo_url'           => $path,
            'uploaded_at'         => now(),
        ]);

        return redirect()->route('orders.show', $order)
                         ->with('success', 'Evidencia subida correctamente.');
    }

    public function destroy(Order $order)
    {
        $this->authorizeAdmin();
        $order->delete();   

        return redirect()->route('orders.index')
                         ->with('success', 'Orden archivada correctamente.');
    }

    public function restore(int $id)
    {
        $this->authorizeAdmin();
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->restore();

        return redirect()->route('orders.archived')
                         ->with('success', 'Orden restaurada correctamente.');
    }

  

    private function authorizeAdmin(): void
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acceso restringido a Administradores.');
        }
    }

    private function authorizeRole(array $roleNames): void
    {
        $roleName = auth()->user()->role->name ?? '';
        if (!in_array($roleName, $roleNames)) {
            abort(403, "Acceso restringido a: " . implode(', ', $roleNames));
        }
    }
}
