<x-mail::message>
@component('mail::message')
# Terima Kasih Telah Memesan

Pesanan Anda dengan ID: {{ $order->id }} sudah kami terima.

Silakan lakukan pembayaran dengan scan kode QRIS di bawah ini:

<img src="{{ $qrisCodeUrl }}" alt="QRIS Code" style="width:200px;">

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent


<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
