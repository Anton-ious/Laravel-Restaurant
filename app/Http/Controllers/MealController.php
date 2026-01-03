<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Category;
use Illuminate\Http\Request;

class MealController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meals = Meal::with('category')->latest()->paginate(10);
        return view("meals.index",compact("meals"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view("meals.create", compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id'=>'required|exists:categories,id',
            'name'=>'required|unique:meals',
            'description'=>'required',
            'price'=>'required|numeric',
            'image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        Meal::create([
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'image'=>$imageName,
        ]);
        return redirect()->route('meals.index')->with('success','Meal created successfully.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(Meal $meal)
    // {
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meal $meal)
    {
        $categories = Category::all();
        return view("meals.edit",compact("meal","categories"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meal $meal)
    {
        $request->validate([
            'category_id'=>'required|exists:categories,id',
            'name'=>'required|unique:meals,name,'.$meal->id,
            'description'=>'required',
            'price'=>'required|numeric',
            'image'=>'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['category_id','name','description','price']);

        if ($request->hasFile('image')) {
            // remove old image if exists
            if ($meal->image) {
                $old = public_path('images/' . $meal->image);
                if (file_exists($old)) { @unlink($old); }
            }
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        $meal->update($data);
        return redirect()->route('meals.index')->with('success','Meal updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meal $meal)
    {
        // delete image file from public/images if present
        if ($meal->image) {
            $imagePath = public_path('images/' . $meal->image);
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }

        $meal->delete();
        return redirect()->route('meals.index')->with('success','Meal deleted successfully.');
    }
}
