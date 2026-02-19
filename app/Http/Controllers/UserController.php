<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function approve($id)
{
    $todo = Todo::findOrFail($id);

    if (!$todo->approved) {
        $todo->approved = true;
        $todo->save();

        // Give credits
        $todo->user->increment('credits', 10);
    }

    return back();
}

}
