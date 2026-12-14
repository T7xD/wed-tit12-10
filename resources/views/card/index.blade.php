@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพรคริสต์มาส')

@section('content')
    <section class="intro-copy">
        <p class="eyebrow"><span aria-hidden="true">✧</span> ฤดูแห่งการแบ่งปัน</p>
        <h1>ส่งความสุข<br><span>ผ่านคำอวยพร</span></h1>
        <p class="intro-description">เขียนข้อความจากใจ แล้วส่งการ์ดคริสต์มาสให้คนพิเศษของคุณ</p>
    </section>

    <section class="greeting-panel" aria-labelledby="form-title">
        <div class="panel-heading">
            <span class="panel-icon" aria-hidden="true">❄</span>
            <div>
                <p class="eyebrow">การ์ดใบพิเศษ</p>
                <h2 id="form-title">เขียนคำอวยพร</h2>
            </div>
        </div>

        <form action="{{ route('card.index') }}" method="get" class="greeting-form">
            <div class="field-row">
                <label for="to">ส่งถึง</label>
                <input id="to" type="text" name="to" maxlength="80" placeholder="ชื่อคนพิเศษ" autocomplete="name" required>
            </div>

            <div class="field-row">
                <label for="from">จาก</label>
                <input id="from" type="text" name="from" maxlength="80" placeholder="ชื่อของคุณ" autocomplete="given-name" required>
            </div>

            <div class="field-row">
                <label for="wish">คำอวยพร</label>
                <textarea id="wish" name="wish" rows="4" maxlength="500" placeholder="ขอให้คริสต์มาสนี้เต็มไปด้วยความสุข..." required></textarea>
            </div>

            <button type="submit" class="submit-button">
                <span>สร้างการ์ดอวยพร</span>
                <span class="button-arrow" aria-hidden="true">→</span>
            </button>
        </form>
    </section>
@endsection