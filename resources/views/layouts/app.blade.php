@php
    $useAdminWorkspace = auth()->check() && auth()->user()->isAdmin();
@endphp

@extends($useAdminWorkspace ? 'layouts.admin' : 'layouts.editorial')
