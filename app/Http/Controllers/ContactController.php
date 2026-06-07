<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class ContactController extends Controller { public function index(){ return view('contact.index'); } public function send(Request $request){ $request->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255','body'=>'required|string|max:2000']); return redirect()->route('products.index')->with('message','お問い合わせを送信しました。'); } }
