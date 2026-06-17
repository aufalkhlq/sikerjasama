<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view menu-management')->only(['index']);
        $this->middleware('permission:create menu-management')->only(['create','store']);
        $this->middleware('permission:update menu-management')->only(['edit','update']);
        $this->middleware('permission:delete menu-management')->only(['destroy']);
    }

    public function index()
    {
        $menus = Menu::with('parent')->orderBy('parent_id')->orderBy('order')->paginate(15)->withQueryString();
        $parents = Menu::whereNull('parent_id')->orderBy('order')->get(['id','name','key']);
        return Inertia::render('Management/Menu/Index', [
            'menus' => $menus,
            'parents' => $parents,
        ]);
    }

    public function create()
    {
        $parents = Menu::whereNull('parent_id')->orderBy('order')->get(['id','name','key']);
        return Inertia::render('Management/Menu/Form', [
            'mode' => 'create',
            'menu' => null,
            'parents' => $parents,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|max:100|unique:menus,key',
            'name' => 'required|string|max:255',
            'route' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $data['is_active'] ?? true;
        Menu::create($data);
        return redirect()->route('menus.index')->with('success', 'Menu created');
    }

    public function edit(Menu $menu)
    {
        $parents = Menu::whereNull('parent_id')->where('id','!=',$menu->id)->orderBy('order')->get(['id','name','key']);
        return Inertia::render('Management/Menu/Form', [
            'mode' => 'edit',
            'menu' => $menu,
            'parents' => $parents,
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'key' => 'required|string|max:100|unique:menus,key,'.$menu->id,
            'name' => 'required|string|max:255',
            'route' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $menu->update($data);
        return redirect()->route('menus.index')->with('success', 'Menu updated');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu deleted');
    }
}

