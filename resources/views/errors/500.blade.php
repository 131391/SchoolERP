@extends('errors.layout')

@section('code', '500')
@section('title', __('Server Error'))

@section('message', __('Our administrative core encountered an internal conflict. This is usually due to a temporary database disconnection or a missing institutional parameter.'))
