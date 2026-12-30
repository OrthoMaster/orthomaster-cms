@extends('emails.template.user-side')
@php use App\Support\Shop\Money; @endphp
{{-- E-mails de la boutique : un seul gabarit, rempli par OrderMailer --}}
@section('title', $subjectLine)

@section('content')
    <div class="content">
        <div class="greeting">Bonjour,</div>
        @foreach ($lines as $line)<p>{{ $line }}</p>@endforeach

        @if ($withItems)
            <table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 15px;">
                @foreach ($order->items as $item)
                    <tr><td style="padding: 8px 0; border-bottom: 1px solid #E9DFD1;">{{ $item->quantity }} × {{ $item->name }}</td><td style="padding: 8px 0; border-bottom: 1px solid #E9DFD1; text-align: right; white-space: nowrap;">{{ Money::format($item->totalHt()) }} HT</td></tr>
                @endforeach
                <tr><td style="padding: 8px 0;"><strong>Total TTC, livraison comprise</strong></td><td style="padding: 8px 0; text-align: right; white-space: nowrap;"><strong>{{ Money::format($order->total_ttc) }}</strong></td></tr>
            </table>
        @endif

        <div><a href="{{ $actionUrl }}" class="action-button">{{ $actionText }}</a></div>
        <p style="margin-top: 30px;">L’équipe OrthoMaster</p>
    </div>
@endsection
