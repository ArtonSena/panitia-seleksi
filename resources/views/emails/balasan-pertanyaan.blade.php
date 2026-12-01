<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tanggapan Pertanyaan - Pansel BUMD Kota Bogor</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #F8FAFC; margin: 0; padding: 24px; color: #1E293B;">
    <div style="max-width: 600px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden;">
        <div style="background: #164A8A; color: #FFFFFF; padding: 20px 24px;">
            <div style="font-size: 12px; letter-spacing: 0.05em; text-transform: uppercase; opacity: 0.85;">
                Panitia Seleksi BUMD Kota Bogor
            </div>
            <h1 style="margin: 6px 0 0; font-size: 18px;">Tanggapan Atas Pertanyaan Anda</h1>
        </div>

        <div style="padding: 24px; line-height: 1.6; font-size: 14px;">
            <p style="margin-top: 0;">Halo <strong>{{ $pertanyaan->nama }}</strong>,</p>
            <p>Berikut tanggapan dari Panitia Seleksi BUMD Kota Bogor terkait pertanyaan yang Anda kirimkan:</p>

            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 16px; margin: 16px 0; border-radius: 8px;">
                <div style="font-size: 12px; color: #64748B; font-weight: bold; margin-bottom: 4px;">PERTANYAAN ANDA:</div>
                <div style="white-space: pre-line; color: #475569;">{{ $pertanyaan->pertanyaan }}</div>
            </div>

            <div style="background: #EFF6FF; border-left: 4px solid #164A8A; padding: 14px 16px; margin: 16px 0; border-radius: 8px;">
                <div style="font-size: 12px; color: #164A8A; font-weight: bold; margin-bottom: 4px;">JAWABAN PANITIA:</div>
                <div style="white-space: pre-line; color: #0B1F3A;">{{ $pertanyaan->catatan_admin }}</div>
            </div>

            <p style="margin-bottom: 0; color: #64748B; font-size: 13px;">
                Hormat kami,<br>
                <strong>Panitia Seleksi BUMD Kota Bogor</strong>
            </p>
        </div>
    </div>
</body>
</html>

