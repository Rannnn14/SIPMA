<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ViolationKeyword extends Model
{
    protected $fillable = [
        'keyword',
        'severity',
        'source',
        'occurrence_count',
    ];

    protected $casts = [
        'occurrence_count' => 'integer',
    ];

    /**
     * Indonesian stopwords to exclude from automatic learning so only meaningful terms are registered.
     */
    public static array $stopwords = [
        'dan', 'di', 'ke', 'dari', 'yang', 'pada', 'untuk', 'ini', 'itu', 'adalah',
        'saya', 'dia', 'mereka', 'kami', 'kita', 'ia', 'anda', 'kamu', 'beliau',
        'dengan', 'saat', 'ketika', 'sudah', 'telah', 'sedang', 'akan', 'bisa', 'dapat',
        'tidak', 'bukan', 'jangan', 'oleh', 'karena', 'sebab', 'sehingga', 'maka',
        'dalam', 'antara', 'atas', 'bawah', 'depan', 'belakang', 'luar', 'serta',
        'atau', 'juga', 'pun', 'lagi', 'lalu', 'kemudian', 'setelah', 'sebelum',
        'mahasiswa', 'mahasiswi', 'teman', 'orang', 'pihak', 'pelapor', 'terlapor',
        'kampus', 'universitas', 'fakultas', 'jurusan', 'prodi', 'kelas', 'ruang',
        'hari', 'jam', 'waktu', 'tanggal', 'melihat', 'ada', 'tersebut', 'kejadian',
        'peristiwa', 'tempat', 'lokasi', 'banyak', 'sangat', 'lebih', 'paling',
        'melakukan', 'tindakan', 'perbuatan', 'terjadi', 'adanya', 'kasus', 'kegiatan',
        'terhadap', 'secara', 'yaitu', 'yakni', 'seperti', 'sebagai', 'ditemukan',
    ];

    /**
     * Base initial keywords derived from SK Rektor UIN Siber Syekh Nurjati Cirebon No. 2079 Tahun 2026
     * tentang Kode Etik dan Perilaku Mahasiswa (khususnya Pasal 12 Klasifikasi Pelanggaran & Pasal 13 Jenis Sanksi).
     */
    public static array $baseKeywords = [
        'Berat' => [
            // Pasal 12 huruf c poin 1: Kekerasan fisik, perkelahian, atau tawuran
            'kekerasan fisik', 'perkelahian', 'tawuran', 'duel', 'berkelahi', 'siksa', 'menyiksa',
            'pukul', 'memukul', 'pemukulan', 'hantam', 'menghantam', 'aniaya', 'menganiaya', 'penganiayaan',
            'keroyok', 'mengeroyok', 'pengeroyokan', 'tendang', 'menendang', 'tampar', 'menampar', 'cekik', 'mencekik',
            'senjata tajam', 'sajam', 'senjata api', 'senpi', 'pistol', 'celurit', 'parang', 'golok', 'pisau', 'badik', 'pedang', 'tusuk', 'menusuk', 'penusukan', 'bacok', 'membacok', 'pembacokan',
            'ancaman pembunuhan', 'membunuh', 'pembunuhan', 'bunuh', 'habisi nyawa', 'pembulian fisik', 'perundungan fisik',

            // Pasal 12 huruf c poin 2: Merusak sarana dan prasarana kampus
            'merusak sarana dan prasarana', 'merusak sarana prasarana', 'merusak sarana kampus', 'merusak prasarana kampus',
            'merusak fasilitas kampus', 'merusak fasilitas', 'merusak gedung', 'perusakan fasilitas', 'pembakaran fasilitas', 'membakar', 'kebakaran', 'pembakaran', 'hancurkan fasilitas',

            // Pasal 12 huruf c poin 3: Tindak kriminal (pencurian, pemerasan, penganiayaan, dll.)
            'tindak kriminal', 'kriminal', 'pencurian', 'curi', 'mencuri', 'maling', 'jambret', 'menjambret', 'penjambretan', 'rampok', 'merampok', 'perampokan', 'bobol', 'membobol', 'curanmor',
            'pemerasan', 'memeras', 'pungli', 'pungutan liar', 'palak', 'memalak', 'pemalakan',
            'judi', 'perjudian', 'judol', 'judi online', 'slot online', 'main slot', 'taruhan',

            // Pasal 12 huruf c poin 4: Penyalahgunaan narkotika dan obat-obatan terlarang & miras
            'penyalahgunaan narkotika', 'obat-obatan terlarang', 'narkoba', 'narkotika', 'sabu', 'ganja', 'ekstasi', 'obat terlarang', 'pil koplo', 'tembakau gorila', 'sinte', 'heroin', 'kokain', 'psikotropika',
            'miras', 'minuman keras', 'alkohol', 'mabuk', 'mabuk-mabukan', 'beralkohol', 'minum miras', 'pesta miras', 'oplosan',

            // Pasal 12 huruf c poin 5: Memalsukan dokumen akademik atau ijazah/sertifikat
            'memalsukan dokumen akademik', 'pemalsuan dokumen akademik', 'ijazah palsu', 'sertifikat palsu', 'transkrip palsu', 'nilai palsu', 'ktm palsu',
            'tanda tangan palsu', 'memalsukan tanda tangan', 'manipulasi nilai', 'ubah nilai', 'suap', 'menyuap', 'penyuapan', 'gratifikasi', 'sogok', 'menyogok',

            // Pasal 12 huruf c poin 6: Menyebarkan konten ujaran kebencian, SARA, atau fitnah yang merugikan nama baik universitas
            'ujaran kebencian', 'sara', 'konten sara', 'fitnah merugikan nama baik', 'merugikan nama baik universitas', 'mencemarkan nama baik universitas', 'fitnah nama baik uin', 'merugikan nama baik uin',

            // Pasal 12 huruf c poin 7: Tindakan asusila atau pelecehan seksual
            'tindakan asusila', 'perbuatan asusila', 'tindak asusila', 'asusila', 'mesum', 'berbuat mesum',
            'pelecehan seksual', 'pelecehan', 'pelecehan fisik', 'cabul', 'pencabulan', 'perkosa', 'pemerkosaan', 'perkosaan', 'pemaksaan asusila',
            'zina', 'berzina', 'perzinahan', 'hubungan badan', 'bersetubuh', 'oral seks',
            'pornografi', 'porno', 'video syur', 'video asusila', 'foto syur', 'foto asusila',
            'eksibisionis', 'eksibisionisme', 'telanjang', 'bugil', 'meraba', 'raba', 'grepe', 'alat kelamin', 'organ intim',

            // Pasal 12 huruf c poin 8: Menjual atau membeli tugas, tugas akhir, skripsi, tesis, atau disertasi (Joki)
            'menjual tugas akhir', 'membeli tugas akhir', 'menjual skripsi', 'membeli skripsi', 'jual skripsi', 'beli skripsi', 'jual tugas akhir', 'beli tugas akhir',
            'jual tesis', 'beli tesis', 'jual disertasi', 'beli disertasi', 'jual tugas', 'beli tugas',
            'joki', 'perjokian', 'joki skripsi', 'joki tugas akhir', 'joki ujian', 'joki tesis', 'joki disertasi', 'jasa joki',
        ],
        'Sedang' => [
            // Pasal 12 huruf b poin 1: Plagiarisme pada tugas individu / terstruktur
            'plagiarisme pada tugas', 'plagiarisme tugas individu', 'plagiat tugas', 'plagiarisme tugas', 'plagiat', 'plagiarisme', 'copy paste tugas', 'menjiplak tugas', 'jiplak tugas',

            // Pasal 12 huruf b poin 2: Mengganggu jalannya perkuliahan
            'mengganggu jalannya perkuliahan', 'mengganggu perkuliahan', 'mengganggu kelas', 'membuat keributan di kelas', 'membuat gaduh', 'kegaduhan di kelas', 'kegaduhan perkuliahan', 'ribut', 'onar', 'membuat keonaran',

            // Pasal 12 huruf b poin 3: Mengambil foto/video dosen/mahasiswa lain tanpa izin di lingkungan kampus
            'mengambil foto tanpa izin', 'mengambil video tanpa izin', 'foto tanpa izin', 'video tanpa izin', 'merekam tanpa izin', 'rekam tanpa izin',
            'mengambil foto dosen tanpa izin', 'mengambil video dosen tanpa izin', 'foto mahasiswa tanpa izin', 'video mahasiswa tanpa izin',

            // Pasal 12 huruf b poin 4: Perundungan siber (cyberbullying), online sexual grooming melalui medsos
            'perundungan siber', 'cyberbullying', 'cyber bullying', 'cyberbully', 'online sexual grooming', 'sexual grooming', 'grooming online', 'grooming',
            'perundungan medsos', 'bully online', 'pembulian', 'bully', 'bullying', 'membuli', 'perundungan', 'merundung', 'labrak', 'melabrak',

            // Pasal 12 huruf b poin 5: Menggunakan media sosial untuk menyebarkan informasi palsu/hoaks
            'informasi palsu', 'menyebarkan informasi palsu', 'menyebarkan hoaks', 'sebar hoaks', 'sebar hoax', 'hoaks', 'hoax', 'berita bohong', 'informasi bohong',

            // Pasal 12 huruf b poin 6: Tidak menghormati dosen, tenaga kependidikan, atau sesama mahasiswa
            'tidak menghormati dosen', 'tidak menghormati tenaga kependidikan', 'tidak menghormati tendik', 'tidak menghormati sesama mahasiswa', 'tidak sopan pada dosen',
            'membentak dosen', 'membentak staf', 'melawan dosen', 'melawan staf', 'mencaci dosen', 'menghina dosen', 'mencaci', 'caci maki', 'memaki', 'makian', 'kata kotor', 'kata kasar', 'umpatan', 'mengumpat', 'bicara kotor', 'bicara kasar',
            'tidak sopan', 'kurang ajar', 'tidak beretika', 'pelecehan verbal', 'catcalling', 'pencemaran nama baik', 'fitnah', 'memfitnah', 'intimidasi', 'mengintimidasi', 'ancam', 'mengancam', 'teror',

            // Pasal 12 huruf b poin 7: Pemalsuan dokumen akademik ringan (seperti izin tidak masuk) & kecurangan akademik sedang
            'pemalsuan dokumen akademik ringan', 'surat izin palsu', 'izin palsu', 'izin tidak masuk palsu',
            'titip absen', 'titip presensi', 'jastip absen', 'absen palsu', 'membolos berjamaah', 'bolos massal',
            'contek', 'mencontek', 'nyontek', 'menyontek', 'contekan', 'kerpekan', 'kopekan', 'ngepek',
            'buka hp saat ujian', 'buka ponsel saat ujian', 'membuka hp saat ujian', 'buka hp ujian', 'lihat hp saat ujian',
            'bocoran soal', 'bocor soal', 'membocorkan soal',
            'vandalisme', 'coret-coret', 'mencoret', 'merusak meja', 'merusak kursi', 'mengotori dinding',
            'demonstrasi liar', 'demo anarkis', 'demo tanpa izin', 'tanpa izin', 'mengunci ruangan', 'menyegel', 'penyegelan',
            'menyalahgunakan stempel', 'menyalahgunakan nama organisasi',
        ],
        'Ringan' => [
            // Pasal 12 huruf a poin 1: Terlambat masuk kelas tanpa alasan yang jelas
            'terlambat masuk kelas', 'terlambat masuk', 'terlambat kuliah', 'terlambat', 'telat',

            // Pasal 12 huruf a poin 2: Berpakaian tidak sesuai ketentuan (tidak menutup aurat, transparan/ketat/sobek)
            'berpakaian tidak sesuai dengan ketentuan', 'berpakaian tidak sesuai ketentuan', 'berpakaian tidak sesuai', 'pakaian tidak sesuai',
            'tidak menutup aurat', 'baju tidak menutup aurat', 'transparan', 'pakaian transparan', 'baju transparan',
            'pakaian ketat', 'baju ketat', 'pakaian sobek', 'baju sobek', 'celana robek', 'celana sobek',
            'sandal', 'sandal jepit', 'nyeker', 'tanpa sepatu', 'tidak memakai sepatu', 'tidak pakai sepatu', 'kaos oblong', 'baju oblong', 'kaos tanpa kerah', 'pakaian tidak rapi', 'baju tidak sopan',

            // Pasal 12 huruf a poin 3: Membuang sampah tidak pada tempatnya
            'membuang sampah tidak pada tempatnya', 'buang sampah tidak pada tempatnya', 'buang sampah sembarangan', 'membuang sampah sembarangan', 'buang sampah', 'sampah sembarangan',

            // Pasal 12 huruf a poin 4: Tidak mengikuti kegiatan akademik tanpa alasan yang sah
            'tidak mengikuti kegiatan akademik', 'tidak ikut kegiatan akademik', 'tidak ikut kuliah tanpa alasan', 'tidak masuk kuliah tanpa alasan', 'absen tanpa alasan',

            // Pasal 12 huruf a poin 5: Berambut gondrong bagi mahasiswa laki-laki
            'berambut gondrong', 'rambut gondrong', 'gondrong bagi laki-laki', 'gondrong bagi mahasiswa laki-laki', 'mahasiswa gondrong',

            // Pasal 12 huruf a poin 6: Merokok di area kampus yang dilarang
            'merokok di area kampus yang dilarang', 'merokok di area kampus', 'merokok di area dilarang', 'merokok di gedung', 'merokok di kelas', 'merokok di kampus', 'merokok', 'rokok', 'vape', 'vaping', 'rokok elektrik',

            // Pasal 12 huruf a poin 7: Menggunakan perangkat kampus untuk kegiatan non-akademik (seperti game di lab komputer)
            'menggunakan perangkat kampus untuk kegiatan non-akademik', 'game di lab komputer', 'game di lab', 'main game di lab', 'main game lab', 'main game di komputer lab', 'perangkat kampus non-akademik', 'kegiatan non-akademik di lab',

            // Tata tertib ketertiban harian lainnya
            'lupa ktm', 'tidak bawa ktm', 'tidak membawa ktm', 'kartu ujian tertinggal',
            'parkir sembarangan', 'parkir liar', 'langgar marka',
        ],
    ];

    /**
     * Get all active keywords grouped by severity with automatic caching.
     */
    public static function getKeywordsGrouped(): array
    {
        return Cache::remember('sipma_violation_keywords_grouped', 300, function () {
            // Seed base keywords if table is empty
            if (self::count() === 0) {
                self::seedBaseKeywords();
            }

            $dbKeywords = self::all();
            $grouped = [
                'Berat' => [],
                'Sedang' => [],
                'Ringan' => [],
            ];
            $dbKeywordSet = [];

            foreach ($dbKeywords as $item) {
                $kw = mb_strtolower($item->keyword, 'UTF-8');
                $dbKeywordSet[$kw] = true;
                if (isset($grouped[$item->severity])) {
                    $grouped[$item->severity][] = $kw;
                }
            }

            // Ensure base keywords are present as fallback only if not overridden in DB
            foreach (self::$baseKeywords as $sev => $kws) {
                foreach ($kws as $kw) {
                    $normalizedKw = mb_strtolower($kw, 'UTF-8');
                    if (!isset($dbKeywordSet[$normalizedKw])) {
                        $grouped[$sev][] = $normalizedKw;
                    }
                }
                $grouped[$sev] = array_values(array_unique($grouped[$sev]));
            }

            return $grouped;
        });
    }

    /**
     * Seed base keywords into the database.
     */
    public static function seedBaseKeywords(): void
    {
        $rows = [];
        $now = now();
        foreach (self::$baseKeywords as $severity => $keywords) {
            foreach ($keywords as $kw) {
                $rows[] = [
                    'keyword' => mb_strtolower(trim($kw), 'UTF-8'),
                    'severity' => $severity,
                    'source' => 'seed',
                    'occurrence_count' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        self::upsert($rows, ['keyword'], ['severity', 'updated_at']);
        Cache::forget('sipma_violation_keywords_grouped');
    }

    /**
     * Continuous Learning Engine:
     * Learns new violation terms from a confirmed or verified chronology text.
     */
    public static function learnFromText(?string $chronology, string $targetSeverity, string $source = 'auto_learned'): array
    {
        if (empty($chronology) || !in_array($targetSeverity, ['Ringan', 'Sedang', 'Berat'])) {
            return [];
        }

        $cleanText = mb_strtolower($chronology, 'UTF-8');
        // Replace punctuation with spaces
        $cleanText = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $cleanText);
        $words = array_values(array_filter(preg_split('/\s+/u', $cleanText), function ($w) {
            return mb_strlen($w, 'UTF-8') >= 3 && !in_array($w, self::$stopwords, true);
        }));

        $learned = [];
        $updated = false;
        $existing = self::pluck('severity', 'keyword')->all();
        $isAdminOverride = ($source === 'admin_confirmed');

        // 1. Check bigrams (2-word phrases)
        $count = count($words);
        for ($i = 0; $i < $count - 1; $i++) {
            $bigram = $words[$i] . ' ' . $words[$i + 1];
            if (isset($existing[$bigram])) {
                if ($isAdminOverride && $existing[$bigram] !== $targetSeverity) {
                    self::where('keyword', $bigram)->update([
                        'severity' => $targetSeverity,
                        'source' => $source,
                    ]);
                    $existing[$bigram] = $targetSeverity;
                    $updated = true;
                }
            } elseif (!in_array($words[$i], self::$stopwords, true) && !in_array($words[$i + 1], self::$stopwords, true)) {
                // If it contains a salient violation root, learn it
                if (self::isCandidateTerm($bigram)) {
                    self::create([
                        'keyword' => $bigram,
                        'severity' => $targetSeverity,
                        'source' => $source,
                        'occurrence_count' => 1,
                    ]);
                    $learned[] = $bigram;
                    $existing[$bigram] = $targetSeverity;
                }
            }
        }

        // 2. Check unigrams (single words)
        foreach ($words as $word) {
            if (isset($existing[$word])) {
                if ($isAdminOverride && $existing[$word] !== $targetSeverity) {
                    self::where('keyword', $word)->update([
                        'severity' => $targetSeverity,
                        'source' => $source,
                    ]);
                    $existing[$word] = $targetSeverity;
                    $updated = true;
                }
                // Increment occurrence
                self::where('keyword', $word)->increment('occurrence_count');
            } elseif (self::isCandidateTerm($word)) {
                self::create([
                    'keyword' => $word,
                    'severity' => $targetSeverity,
                    'source' => $source,
                    'occurrence_count' => 1,
                ]);
                $learned[] = $word;
                $existing[$word] = $targetSeverity;
            }
        }

        if (!empty($learned) || $updated) {
            Cache::forget('sipma_violation_keywords_grouped');
        }

        return $learned;
    }

    /**
     * Check if a term looks like an actionable violation candidate (not an everyday non-violation word).
     */
    protected static function isCandidateTerm(string $term): bool
    {
        if (mb_strlen($term, 'UTF-8') < 4) {
            return false;
        }

        if (in_array($term, self::$stopwords, true)) {
            return false;
        }

        return true;
    }
}
