@extends("layouts.layout")

@section('title', 'Dashboard Page')

@section('content')

<h2>Hi, "{{ auth()->user()->name }}", welcome to the Dashboard</h2>

<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique quia quisquam natus autem quas odio, sapiente dicta. Cupiditate placeat laborum incidunt voluptates maiores debitis, libero qui sapiente aliquam similique fugiat!</p>

@endsection