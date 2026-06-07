@php($r = $reservation)
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width"></head>
<body style="margin:0;background:#f7f3ea;font-family:Arial,Helvetica,sans-serif;color:#16312b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f3ea;padding:24px 0;">
        <tr><td align="center">
            <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e9dec5;">
                <tr>
                    <td style="background:#16312b;padding:28px 32px;text-align:center;">
                        <div style="color:#c2a36b;font-size:24px;font-weight:bold;letter-spacing:1px;">Vivre Boutique Hotel</div>
                        <div style="color:#dce9e2;font-size:12px;letter-spacing:2px;text-transform:uppercase;margin-top:4px;">Rezervasyon Talebi Alındı</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px;">
                        <p style="margin:0 0 16px;font-size:16px;">Sayın <strong>{{ $r->guest_name }}</strong>,</p>
                        <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#284c3e;">
                            Rezervasyon talebiniz başarıyla alınmıştır. Aşağıdaki detayları inceleyebilirsiniz.
                            Talebiniz onaylandığında sizi ayrıca bilgilendireceğiz.
                        </p>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f3ea;border-radius:12px;padding:8px 0;">
                            <tr><td style="padding:10px 20px;font-size:13px;color:#3f775f;">Rezervasyon No</td><td style="padding:10px 20px;font-size:14px;font-weight:bold;text-align:right;">{{ $r->reference }}</td></tr>
                            <tr><td style="padding:10px 20px;font-size:13px;color:#3f775f;">Oda</td><td style="padding:10px 20px;font-size:14px;text-align:right;">{{ $r->roomType?->name }}</td></tr>
                            <tr><td style="padding:10px 20px;font-size:13px;color:#3f775f;">Giriş</td><td style="padding:10px 20px;font-size:14px;text-align:right;">{{ $r->check_in->translatedFormat('d M Y') }} ({{ site('check_in_time') }})</td></tr>
                            <tr><td style="padding:10px 20px;font-size:13px;color:#3f775f;">Çıkış</td><td style="padding:10px 20px;font-size:14px;text-align:right;">{{ $r->check_out->translatedFormat('d M Y') }} ({{ site('check_out_time') }})</td></tr>
                            <tr><td style="padding:10px 20px;font-size:13px;color:#3f775f;">Misafir</td><td style="padding:10px 20px;font-size:14px;text-align:right;">{{ $r->adults }} yetişkin{{ $r->children ? ', '.$r->children.' çocuk' : '' }}</td></tr>
                            <tr><td style="padding:10px 20px;font-size:13px;color:#3f775f;">Konaklama</td><td style="padding:10px 20px;font-size:14px;text-align:right;">{{ $r->nights }} gece</td></tr>
                            <tr><td style="padding:14px 20px;font-size:14px;color:#16312b;font-weight:bold;border-top:1px solid #e9dec5;">Toplam</td><td style="padding:14px 20px;font-size:18px;font-weight:bold;text-align:right;border-top:1px solid #e9dec5;color:#16312b;">{{ money($r->total_price) }}</td></tr>
                        </table>

                        @if($r->notes)
                            <p style="margin:18px 0 0;font-size:13px;color:#284c3e;"><strong>Notunuz:</strong> {{ $r->notes }}</p>
                        @endif

                        <p style="margin:24px 0 0;font-size:13px;line-height:1.6;color:#284c3e;">
                            Sorularınız için <a href="tel:{{ site('contact_phone_e164') }}" style="color:#a8854f;">{{ site('contact_phone') }}</a>
                            numaralı telefondan bize ulaşabilirsiniz.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#0c1d19;padding:18px 32px;text-align:center;">
                        <div style="color:#8fb8a4;font-size:12px;">{{ site('address') }}</div>
                        <div style="color:#5e937b;font-size:11px;margin-top:4px;">© {{ date('Y') }} {{ site('name') }}</div>
                    </td>
                </tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
