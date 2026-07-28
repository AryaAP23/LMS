<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Upload File Size Limits (dalam KB)
    |--------------------------------------------------------------------------
    |
    | Semua batas ukuran file upload di aplikasi LMS.
    | Nilai dalam satuan KILOBYTE (KB) karena mengikuti konvensi
    | Laravel validator rule "max:" yang menggunakan KB.
    |
    | Referensi batas server:
    |   - PHP  : upload_max_filesize = 64M, post_max_size = 64M
    |   - Nginx: client_max_body_size = 100M
    |
    */

    // Thumbnail / cover pelatihan (jpg, jpeg, png, webp)
    'thumbnail_max_kb' => env('UPLOAD_THUMBNAIL_MAX_KB', 3072),   // 3 MB

    // Sub-Materi: file dokumen (PDF, PPT, PPTX)
    'materi_doc_max_kb' => env('UPLOAD_MATERI_DOC_MAX_KB', 10240),  // 10 MB

    // Sub-Materi: file video (MP4, MOV, AVI, MKV)
    'materi_video_max_kb' => env('UPLOAD_MATERI_VIDEO_MAX_KB', 1048576), // 1 GB

    // Tanda tangan direktur (PNG, JPG, JPEG)
    'ttd_max_kb' => env('UPLOAD_TTD_MAX_KB', 2048),   // 2 MB

    // Sertifikat eksternal (PDF)
    'sertifikat_max_kb' => env('UPLOAD_SERTIFIKAT_MAX_KB', 5120),   // 5 MB

    /*
    |--------------------------------------------------------------------------
    | Chunked Upload Settings
    |--------------------------------------------------------------------------
    |
    | Pengaturan untuk fitur chunked upload pada Sub-Materi.
    | CHUNK_SIZE_MB: ukuran setiap potongan file yang dikirim per request.
    | CHUNK_TTL_HOURS: berapa jam chunk yang belum selesai akan dibersihkan.
    |
    */

    // Ukuran 1 chunk dalam BYTES (dipakai di frontend via JS)
    'chunk_size_bytes' => env('UPLOAD_CHUNK_SIZE_BYTES', 5 * 1024 * 1024), // 5 MB

    // Berapa jam chunk temp disimpan sebelum dianggap gagal & dibersihkan
    'chunk_ttl_hours' => env('UPLOAD_CHUNK_TTL_HOURS', 24),

    // Direktori penyimpanan chunk sementara (relatif dari storage/app/)
    'chunk_dir' => env('UPLOAD_CHUNK_DIR', 'chunks'),

];
