<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreCareerRequest;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        return view('user.careers.index', [
            'careers' => [
                [
                    'id' => 1,
                    'name' => 'Monaco FC'
                ],
                [
                    'id' => 2,
                    'name' => 'Paris FC'
                ]
            ]
        ]);
    }

    public function create()
    {
        return view('user.careers.create');
    }

    public function store(StoreCareerRequest $request)
    {
        $validated = $request->validated();

        // if ( check processing or database errors ) {
        //     return redirect()->back()->with('error', 'Erro ao realizar a operação!');
        // } else {
        //     return redirect()->route('admin.subjects.index')->with('success', 'Alteração realizada com sucesso!');
        // }

        return redirect()->route('user.careers.index')->with('success', 'Alteração realizada com sucesso!');
    }

    public function detail(string $id){
        return view(
            'user.careers.detail',
            [
                'career' => [
                    'id' => 1,
                    'name' => 'Monaco FC'
                ]
            ]
        );
    }

    public function edit(string $id){
        return view(
            'user.careers.edit',
            [
                'career' => [
                    'id' => 1,
                    'name' => 'Monaco FC'
                ]
            ]
        );
    }

    public function update(Request $request){
        if(strlen($request->get("name")) == 0) {
            return redirect()->back()->with('error', 'Erro ao realizar a operação');
        }
        else {
            return redirect()->route('user.careers.index')->with('success', 'sucesso ao realizar a operação!');
        }
    }

    public function destroy($id)
{
    // Futuramente:
    // Career::findOrFail($id)->delete();

    return redirect()
        ->route('user.careers.index')
        ->with('success', 'Carreira excluída com sucesso!');
}

}
