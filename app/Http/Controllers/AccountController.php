<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Validation\Rule;
class AccountController extends Controller { public function edit(){ $user=Auth::user(); return view('account.edit',compact('user')); } public function update(Request $request){ $user=Auth::user(); $request->validate(['name'=>'required|string|max:255','name_kanji'=>'required|string|max:255','name_kana'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('users')->ignore($user->id)]]); $user->update($request->only(['name','name_kanji','name_kana','email'])); return redirect()->route('mypage')->with('message','アカウント情報を更新しました。'); } }
