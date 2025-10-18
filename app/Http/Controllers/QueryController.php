<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Student;
use Illuminate\Http\Request;

class QueryController extends Controller
{

    public function expensiveProducts()
    {
        $products = Product::where('price', '>', 100000)
            ->with('category')
            ->get();

        return view('queries.expensive_products', compact('products'));
    }


    public function categoryWithProductCount()
    {
        $categories = Category::withCount('products')->get();

        return view('queries.category_counts', compact('categories'));
    }


    public function studentsWithCourseCount()
    {
        $students = Student::withCount('courses')->get();

        return view('queries.students_course_count', compact('students'));
    }
}
