<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width,initial-scale=1,viewport-fit=cover" name="viewport" />
    <meta content="Potong gambar untuk grid profil langsung di browser." name="description" />
    <title>SplitFeed TikTok | Ainun Ijlal Studio</title>
    <link href="{{ asset('favicon.png') }}" rel="icon" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link href="{{ asset('css/splitfeed-base.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/studio-green-v2.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/studio-motion-v2.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/splitfeed-green-v2.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/splitfeed-grid-v1.css') }}" rel="stylesheet" />
    <script defer="" src="{{ asset('js/studio-general-v4.js') }}"></script>
    <script defer="" src="{{ asset('js/splitfeed-tt.js') }}"></script>
</head>

<body class="split-page">@include('partials.studio-header')<main>
        <div class="wrap">
            <a class="split-back" href="{{ route('tools.index') }}"> Semua tools</a>
            <header class="top">
                <h1>SplitFeed <em>TikTok</em></h1>
                <p class="sub">Upload satu foto atau desain, potong jadi tiga postingan yang tersambung rapi di grid
                    profil TikTok. Ukuran totalnya persis <b>lebar 716 px × tinggi 312 px</b> untuk satu baris, dibagi
                    tiga kolom: <b>239 + 238 + 239 px</b>.</p>
                <p class="design-size"><span>UKURAN AWAL DESAIN</span><strong>716 × 312 px · 3 postingan</strong></p>
            </header>
            <img class="split-banner" src="{{ asset('banner/08-splitfeed-tiktok.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
            <nav aria-label="Pilih platform" class="split-tabs"><a href="{{ route('tools.splitfeed') }}">Instagram</a><a
                    aria-current="page" href="{{ route('tools.splitfeed.tiktok') }}">TikTok</a></nav>
            <div aria-hidden="true" class="sticky-sentinel"></div>
            <div class="layout">
                <section aria-label="Pengaturan" class="panel controls">
                    <div class="group">
                        <h2><span class="n">1</span> Foto</h2>
                        <p class="hint">Foto apa pun bisa: panorama, poster, atau desain lebar. Prosesnya langsung di
                            browser kamu, foto tidak dikirim ke mana pun.</p>
                        <button class="drop" id="drop" type="button">
                            <svg aria-hidden="true" fill="none" height="34" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24"
                                width="34">
                                <rect height="18" rx="3" width="18" x="3" y="3"></rect>
                                <circle cx="9" cy="9" r="2"></circle>
                                <path d="m21 15-4.5-4.5L6 21"></path>
                            </svg>
                            <strong>Upload foto</strong>
                            <span>Ketuk untuk memilih, seret &amp; letakkan file ke sini, atau tempel (Ctrl+V)</span>
                        </button>
                        <input accept="image/*" hidden="" id="file" type="file" />
                        <div class="fileinfo" id="fileinfo"></div>
                        <div class="row" style="margin-top:10px">
                            <button class="btn" id="demoBtn" type="button">Pakai gambar contoh</button>
                        </div>
                    </div>
                    <div class="group">
                        <h2><span class="n">2</span> Bentuk grid</h2>
                        <p class="hint">Pilih grid 3 kolom atau atur jumlah kolom dan baris secara kustom. Profil asli
                            tetap memiliki 3 kolom.</p>
                        <div aria-label="Jumlah baris" class="seg" id="rowsSeg" role="group">
                            <button aria-pressed="true" data-rows="1" type="button">3 × 1<small>3
                                    postingan</small></button>
                            <button aria-pressed="false" data-rows="2" type="button">3 × 2<small>6
                                    postingan</small></button>
                            <button aria-pressed="false" data-rows="3" type="button">3 × 3<small>9
                                    postingan</small></button>
                            <button aria-pressed="false" data-rows="custom" id="customGridButton"
                                type="button">Kustom</button>
                        </div>
                        <div class="custom-grid" hidden="" id="customGrid"><label>Kolom <input id="customCols"
                                    inputmode="numeric" max="6" min="1" step="1" type="number"
                                    value="3" /></label><label>Baris <input id="customRows" inputmode="numeric"
                                    max="12" min="1" step="1" type="number"
                                    value="4" /></label><button class="btn" id="applyGrid"
                                type="button">Terapkan</button>
                            <p aria-live="polite" id="gridMessage">Maksimal 24 potongan. Profil Instagram dan TikTok
                                tetap menampilkan 3 kolom.</p>
                        </div>
                        <p class="hint" style="margin-top:14px">Ukuran total hasil:</p>
                        <div aria-label="Ukuran tiap potongan" class="seg" id="ratioSeg" role="group">
                            <button aria-pressed="true" data-h="1" type="button">716 × 312<small>persis
                                    ukuranmu</small></button>
                            <button aria-pressed="false" data-h="2" type="button">1432 × 624<small>2× lebih
                                    tajam</small></button>
                            <button aria-pressed="false" data-h="3" type="button">2148 × 936<small>3× paling
                                    tajam</small></button>
                        </div>
                        <p class="hint" id="ratioNote" style="margin-top:10px"></p>
                    </div>
                    <div class="group">
                        <h2><span class="n">3</span> Posisi foto</h2>
                        <p class="hint">Seret foto di pratinjau untuk menggeser, cubit atau scroll untuk zoom.</p>
                        <div aria-label="Cara foto mengisi bidang" class="seg" id="fitSeg" role="group">
                            <button aria-pressed="true" data-fit="cover" type="button">Isi penuh<small>tepi
                                    terpotong</small></button>
                            <button aria-pressed="false" data-fit="contain" type="button">Muat utuh<small>ada latar
                                    pengisi</small></button>
                        </div>
                        <label class="slider">Zoom
                            <input id="zoom" max="300" min="100" step="1" type="range"
                                value="100" />
                            <input aria-label="Nilai zoom dalam persen" class="range-value" id="zoomOut"
                                inputmode="numeric" max="300" min="100" step="1" type="number"
                                value="100" /><span aria-hidden="true" class="range-unit">%</span>
                        </label>
                        <div hidden="" id="bgRow">
                            <p class="hint" style="margin-top:12px">Latar pengisi ruang kosong:</p>
                            <div class="row">
                                <button aria-pressed="true" class="btn" id="bgBlur" type="button">Blur
                                    foto</button>
                                <button aria-pressed="false" class="btn" id="bgColorBtn"
                                    type="button">Warna</button>
                                <input aria-label="Pilih warna latar" id="bgColor" type="color"
                                    value="#17171c" />
                            </div>
                        </div>
                        <div class="row" style="margin-top:14px">
                            <button class="btn" id="centerBtn" type="button">Tengahkan</button>
                            <button class="btn" id="rotateBtn" type="button">Putar 90°</button>
                            <button class="btn" id="resetBtn" type="button">Reset</button>
                        </div>
                    </div>
                    <div class="group">
                        <h2><span class="n">4</span> Pratinjau grid</h2>
                        <label class="slider" style="margin-top:2px">Jarak antar postingan
                            <input id="gap" max="14" min="0" step="1" type="range"
                                value="3" />
                            <input aria-label="Jarak antar postingan dalam piksel" class="range-value" id="gapOut"
                                inputmode="numeric" max="14" min="0" step="1" type="number"
                                value="3" /><span aria-hidden="true" class="range-unit">px</span>
                        </label>
                        <div class="row" style="margin-top:10px">
                            <button aria-pressed="true" class="btn" id="numBtn" type="button">Nomor urutan
                                upload</button>
                        </div>
                        <p class="hint" style="margin-top:10px">Nomor di pratinjau adalah urutan upload ke TikTok.
                            Upload nomor <b>1 dulu</b> — itu potongan kanan bawah — supaya hasil akhirnya tersusun benar
                            di profil. Pratinjau ini berukuran total 716 × 312 px per baris.</p>
                    </div>
                    <div class="group">
                        <h2><span class="n">5</span> Unduh hasil</h2>
                        <div aria-label="Format file" class="seg" id="fmtSeg" role="group">
                            <button aria-pressed="true" data-fmt="jpg" type="button">JPG<small>ringan, untuk
                                    foto</small></button>
                            <button aria-pressed="false" data-fmt="png" type="button">PNG<small>tajam, untuk
                                    desain</small></button>
                        </div>
                        <label class="slider" id="qualityRow">Kualitas JPG
                            <input id="quality" max="100" min="70" step="1" type="range"
                                value="92" />
                            <input aria-label="Kualitas JPG dalam persen" class="range-value" id="qualityOut"
                                inputmode="numeric" max="100" min="70" step="1" type="number"
                                value="92" /><span aria-hidden="true" class="range-unit">%</span>
                        </label>
                        <button class="primary" id="zipBtn" style="margin-top:14px" type="button">Unduh semua
                            potongan (ZIP)</button>
                        <div class="tiles" id="tiles"></div>
                    </div>
                </section>
                <div class="stage-col">
                    <section aria-label="Pratinjau" class="panel stage">
                        <div class="stage-head">
                            <b>Pratinjau grid</b>
                            <span id="sizeInfo"></span>
                        </div>
                        <div class="canvas-zone">
                            <div class="frame" id="frame">
                                <canvas id="preview"></canvas>
                                <div class="overlay" id="overlay"></div>
                            </div>
                        </div>
                        <p class="stage-foot" id="stageFoot"></p>
                    </section>
                </div>
            </div>
            <section class="panel how">
                <h2>Cara upload ke TikTok supaya tersambung</h2>
                <div class="steps">
                    <div class="step"><span class="n">1</span><b>Potong di sini</b>
                        <p>Atur foto sampai pas di pratinjau, lalu unduh ZIP-nya. Nama file sudah berurutan:
                            <i>urutan-01</i>, <i>urutan-02</i>, dan seterusnya.</p>
                    </div>
                    <div class="step"><span class="n">2</span><b>Upload dari nomor 1</b>
                        <p>Posting satu per satu mulai dari <i>urutan-01</i> sebagai postingan foto (Photo Mode). TikTok
                            menaruh postingan terbaru di kiri atas, jadi potongan terakhir yang kamu upload akan jadi
                            kiri atas — persis susunan aslinya.</p>
                    </div>
                    <div class="step"><span class="n">3</span><b>Jangan di-crop lagi</b>
                        <p>Upload file apa adanya tanpa zoom atau geser, supaya sambungan antar potongannya tidak
                            bergeser.</p>
                    </div>
                    <div class="step"><span class="n">4</span><b>Posting berurutan</b>
                        <p>Selesaikan semua potongan tanpa diselingi postingan lain dan jangan sematkan (pin) postingan
                            lain di antaranya. Kalau diselingi, grid-nya akan pecah dan tidak tersambung.</p>
                    </div>
                </div>
                <p class="note"><b>Ukuran 716 × 312 px.</b> Satu baris grid dibagi tiga kolom selebar 239, 238, dan
                    239 px (total tepat 716 px) dengan tinggi 312 px per potongan. Ukuran ini kecil untuk diupload, jadi
                    TikTok akan memperbesarnya dan hasil bisa kurang tajam. Kalau mau tampilan yang sama persis tapi
                    lebih tajam, pakai pilihan 1432 × 624 (2×) atau 2148 × 936 (3×) — rasionya sama, hanya resolusinya
                    lebih besar.</p>
            </section>
        </div>
        <div class="mobilebar">
            <button class="primary" id="zipBtnMobile" type="button">Unduh semua potongan (ZIP)</button>
        </div>
    </main>
</body>

</html>
