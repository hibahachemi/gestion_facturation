<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{

    public function index()
    {
        return Client::latest()->get();
    }

    public function store(Request $request)
    {

        $request->validate([
            'nom' => 'required'
        ]);

        $client = Client::create($request->all());

        return response()->json($client,201);

    }

    public function show($id)
    {
        return Client::findOrFail($id);
    }

    public function update(Request $request,$id)
    {

        $client = Client::findOrFail($id);

        $client->update($request->all());

        return response()->json($client);

    }

    public function destroy($id)
    {

        $client = Client::findOrFail($id);

        $client->delete();

        return response()->json([
            "message"=>"Client supprimé"
        ]);

    }

}