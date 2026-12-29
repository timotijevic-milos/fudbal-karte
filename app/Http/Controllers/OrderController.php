<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\OrderUpdateRequest;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administracija porudzbina: CRUD (uloga: admin).
 */
class OrderController extends Controller
{
    /**
     * Lista svih porudzbina.
     */
    public function index(Request $request): View
    {
        $orders = Order::all();

        return view('order.index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Forma za novu porudzbinu.
     */
    public function create(Request $request): View
    {
        return view('order.create', [
            'users' => User::orderBy('name')->get(),
        ]);
    }

    /**
     * Cuva novu porudzbinu posle validacije.
     */
    public function store(OrderStoreRequest $request): RedirectResponse
    {
        $order = Order::create($request->validated());

        $request->session()->flash('order.id', $order->id);

        return redirect()->route('orders.index');
    }

    /**
     * Detalji jedne porudzbine.
     */
    public function show(Request $request, Order $order): View
    {
        return view('order.show', [
            'order' => $order,
        ]);
    }

    /**
     * Forma za izmenu porudzbine.
     */
    public function edit(Request $request, Order $order): View
    {
        return view('order.edit', [
            'order' => $order,
            'users' => User::orderBy('name')->get(),
        ]);
    }

    /**
     * Cuva izmene porudzbine.
     */
    public function update(OrderUpdateRequest $request, Order $order): RedirectResponse
    {
        $order->update($request->validated());

        $request->session()->flash('order.id', $order->id);

        return redirect()->route('orders.index');
    }

    /**
     * Brise porudzbinu.
     */
    public function destroy(Request $request, Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index');
    }
}
