@extends('layouts.app')

@section('title', 'การ์ดถึง' . $to)

@section('content')
    <article class="greeting-card">
        <div class="card-decoration" aria-hidden="true"><span>✦</span><span>❄</span><span>✦</span></div>
        <p class="eyebrow">ส่งต่อความสุขในวันคริสต์มาส</p>
        <h1>สุขสันต์วันคริสต์มาส</h1>
        <p class="card-recipient">ถึง <span>{{ $to }}</span></p>
        <div class="card-divider" aria-hidden="true"><span>❄</span></div>
        <p class="card-wish">{{ $wish }}</p>
        <p class="card-sender">ด้วยรักจาก <span>{{ $from }}</span></p>
        <a class="back-link" href="{{ route('card.index') }}">
            <span aria-hidden="true">←</span> สร้างการ์ดใหม่
        </a>
    </article>

@endsection