@extends('layouts.app')
@section('heading','Live currency exchange rates')
@section('content')
<div class="panel"><p class="text-secondary">Public API: open.er-api.com | Base currency: <strong>{{ $base }}</strong></p><p>Last updated: {{ $updated }}</p>
<table class="table"><thead><tr><th>Currency</th><th>Rate for 1 {{ $base }}</th></tr></thead><tbody>@foreach($rates as $currency=>$rate)<tr><td>{{ $currency }}</td><td>{{ number_format($rate,4) }}</td></tr>@endforeach</tbody></table></div>
@endsection
