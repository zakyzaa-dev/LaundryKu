<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan LaundryKu</title>
</head>

<body
    style="margin: 0; padding: 24px 12px; background-color: #f3f4f6; font-family: Arial, Helvetica, sans-serif; color: #1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                    style="max-width: 480px; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;">
                    <tr>
                        <td style="padding: 24px;">
                            {{-- HEADER NOTA --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                                style="text-align: center;">
                                <tr>
                                    <td style="padding-bottom: 10px;">
                                        <span
                                            style="display: inline-block; background-color: #dbeafe; color: #1d4ed8; font-size: 11px; font-weight: bold; letter-spacing: 0.5px; padding: 5px 12px; border-radius: 999px;">
                                            DETAIL PESANAN &amp; TOKEN
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h2 style="margin: 0; font-size: 22px; font-weight: bold; color: #111827;">
                                            LaundryKu</h2>
                                        <p style="margin: 4px 0 0; font-size: 12px; color: #6b7280;">
                                            Gawaran, Trimulyo &bull; {{ date('d M Y') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            {{-- PESAN PEMBUKA --}}
                            <p style="margin: 18px 0 0; font-size: 14px; line-height: 1.6; color: #374151;">
                                Halo <strong>{{ $full_name }}</strong>, terima kasih sudah memesan di LaundryKu.
                                Berikut rincian pesanan cucian kamu:
                            </p>

                            {{-- GARIS PEMBATAS RESI --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                                style="margin: 16px 0;">
                                <tr>
                                    <td style="border-top: 2px dashed #d1d5db; font-size: 0; line-height: 0;">&nbsp;
                                    </td>
                                </tr>
                            </table>

                            {{-- RINCIAN PESANAN --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                                style="font-size: 14px;">
                                <tr>
                                    <td style="padding: 6px 0; color: #6b7280;">Nama Pelanggan</td>
                                    <td align="right" style="padding: 6px 0; font-weight: bold; color: #111827;">
                                        {{ $full_name }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; color: #6b7280;">Jenis Layanan</td>
                                    <td align="right" style="padding: 6px 0; font-weight: bold; color: #111827;">
                                        {{ $service }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; color: #6b7280;">Berat Total</td>
                                    <td align="right" style="padding: 6px 0; font-weight: bold; color: #111827;">
                                        {{ $weight }} Kg
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; color: #6b7280;">Total Harga</td>
                                    <td align="right" style="padding: 6px 0; font-weight: bold; color: #1d4ed8;">
                                        {{ $price }}
                                    </td>
                                </tr>
                                @if (filled($note))
                                    <tr>
                                        <td valign="top" style="padding: 6px 0; color: #6b7280;">Catatan</td>
                                        <td align="right" valign="top"
                                            style="padding: 6px 0 6px 16px; font-weight: bold; color: #111827; max-width: 260px;">
                                            {{ $note }}
                                        </td>
                                    </tr>
                                @endif
                            </table>

                            {{-- GARIS PEMBATAS RESI --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                                style="margin: 16px 0;">
                                <tr>
                                    <td style="border-top: 2px dashed #d1d5db; font-size: 0; line-height: 0;">&nbsp;
                                    </td>
                                </tr>
                            </table>

                            {{-- TOKEN LACAK --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                                style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px;">
                                <tr>
                                    <td style="padding: 14px 16px;">
                                        <div
                                            style="font-size: 12px; font-weight: bold; color: #1d4ed8; margin-bottom: 4px;">
                                            Token Resi Anda
                                        </div>
                                        <div
                                            style="font-size: 18px; font-weight: bold; color: #1e3a8a; letter-spacing: 0.5px; word-break: break-all;">
                                            {{ $token }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            {{-- FOOTER STRUCT --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                                style="margin-top: 20px; text-align: center;">
                                <tr>
                                    <td style="font-size: 12px; color: #6b7280; line-height: 1.5;">
                                        Simpan token resi untuk melacak status laundry Anda secara online disini
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
