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
        href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;1,500&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link href="{{ asset('css/splitfeed-base.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/terracotta.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/splitfeed-theme.css') }}" rel="stylesheet" />
    <script defer="" src="{{ asset('js/studio-general.js') }}"></script>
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
                        <div aria-label="Tampilan pratinjau profil" class="profile-controls" role="group">
                            <span>Tampilan pratinjau</span><button aria-pressed="true" id="withProfile"
                                type="button">Dengan profil</button><button aria-pressed="false" id="withoutProfile"
                                type="button">Hanya grid</button></div>
                        <p class="profile-helper">Profil contoh tidak dapat diedit dan akan tersembunyi saat menggulir
                            pengaturan.</p>
                        <div class="stage-head">
                            <b>Pratinjau di grid profil</b>
                            <span id="sizeInfo"></span>
                        </div>
                        <div class="canvas-zone">
                            <div class="profile-shell">
                                <div class="pf tt">
                                    <div class="bar"><span>✎</span><span></span><span>☰</span></div>
                                    <div class="head">
                                        <div class="col"><b class="nm">Ainun Ijlal ▾</b><span
                                                class="m">@ainunijlal</span>
                                            <div class="st">
                                                <div><b>2.958</b><span>Mengikuti</span></div>
                                                <div><b>13,2 rb</b><span>Pengikut</span></div>
                                                <div><b>485,9 rb</b><span>Suka</span></div>
                                            </div>
                                        </div>
                                        <div class="pa"><img alt="Foto profil"
                                                src="data:image/jpeg;base64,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" />
                                        </div>
                                    </div>
                                    <div class="bio"><b>Website Freelancer</b><br />Business Inquiries &amp;
                                        Partnership :<br />DM<br /><b>https://linktr.ee/ainunijlal</b></div>

                                    <div class="tabs"><span
                                            class="on">|||▾</span><span>🛍</span><span>🔒</span><span>⇄</span><span>🔖</span><span>♡</span>
                                    </div>
                                </div>
                            </div>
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
