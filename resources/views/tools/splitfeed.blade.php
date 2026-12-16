<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><title>SplitFeed | Ainun Ijlal Studio</title><meta name="description" content="Potong foto menjadi grid Instagram langsung di browser."><link rel="icon" href="{{ asset('favicon.png') }}"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('css/splitfeed.css') }}"><link rel="stylesheet" href="{{ asset('css/tool-shell.css') }}"></head><body class="split-body"><header class="tool-nav"><div class="tool-nav-inner"><a class="tool-brand" href="{{ route('home') }}"><img src="{{ asset('logo.png') }}" alt=""><span>Ainun Ijlal<b>.</b> <small>STUDIO</small></span></a><nav class="tool-nav-links" aria-label="Navigasi utama"><a href="{{ route('home') }}#katalog">Katalog Web</a><a href="{{ route('tools.index') }}">Tools</a><a href="{{ route('home') }}#custom">Kontak</a></nav></div></header><div class="tool-back-wrap"><a class="tool-back" href="{{ route('tools.index') }}">← Semua tools</a></div>
<div class="wrap">
  <header class="top">
    <h1>SplitFeed <span class="grad">Instagram</span></h1>
    <p class="sub">Upload satu foto atau desain, potong jadi beberapa postingan yang tersambung rapi di grid profil — seperti banner “COMING SOON” tiga kolom. Ukuran tiap potongan mengikuti grid Instagram sekarang: <b>3:4 (1080 × 1440 px)</b>.</p>
  </header>

  <div class="layout">
    <section class="panel controls" aria-label="Pengaturan">
      <div class="group">
        <h2><span class="n">1</span> Foto</h2>
        <p class="hint">Foto apa pun bisa: panorama, poster, atau desain lebar. Prosesnya langsung di browser kamu, foto tidak dikirim ke mana pun.</p>
        <button class="drop" id="drop" type="button">
          <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="m21 15-4.5-4.5L6 21"/></svg>
          <strong>Upload foto</strong>
          <span>Ketuk untuk memilih, seret &amp; letakkan file ke sini, atau tempel (Ctrl+V)</span>
        </button>
        <input type="file" id="file" accept="image/*" hidden>
        <div class="fileinfo" id="fileinfo"></div>
        <div class="row" style="margin-top:10px">
          <button class="btn" id="demoBtn" type="button">Pakai gambar contoh</button>
        </div>
      </div>

      <div class="group">
        <h2><span class="n">2</span> Bentuk grid</h2>
        <p class="hint">Tiga kolom selalu, seperti grid profil Instagram. Pilih berapa baris yang mau dipakai.</p>
        <div class="seg" id="rowsSeg" role="group" aria-label="Jumlah baris">
          <button type="button" data-rows="1" aria-pressed="true">3 × 1<small>3 postingan</small></button>
          <button type="button" data-rows="2" aria-pressed="false">3 × 2<small>6 postingan</small></button>
          <button type="button" data-rows="3" aria-pressed="false">3 × 3<small>9 postingan</small></button>
        </div>
        <p class="hint" style="margin-top:14px">Ukuran tiap potongan:</p>
        <div class="seg" id="ratioSeg" role="group" aria-label="Ukuran tiap potongan">
          <button type="button" data-h="1440" aria-pressed="true">3 : 4<small>1080×1440 · grid sekarang</small></button>
          <button type="button" data-h="1350" aria-pressed="false">4 : 5<small>1080×1350 · feed</small></button>
          <button type="button" data-h="1080" aria-pressed="false">1 : 1<small>1080×1080 · lama</small></button>
        </div>
        <p class="hint" id="ratioNote" style="margin-top:10px"></p>
      </div>

      <div class="group">
        <h2><span class="n">3</span> Posisi foto</h2>
        <p class="hint">Seret foto di pratinjau untuk menggeser, cubit atau scroll untuk zoom.</p>
        <div class="seg" id="fitSeg" role="group" aria-label="Cara foto mengisi bidang">
          <button type="button" data-fit="cover" aria-pressed="true">Isi penuh<small>tepi terpotong</small></button>
          <button type="button" data-fit="contain" aria-pressed="false">Muat utuh<small>ada latar pengisi</small></button>
        </div>
        <label class="slider">Zoom
          <input type="range" id="zoom" min="100" max="300" value="100" step="1">
          <output id="zoomOut">100%</output>
        </label>
        <div id="bgRow" hidden>
          <p class="hint" style="margin-top:12px">Latar pengisi ruang kosong:</p>
          <div class="row">
            <button class="btn" id="bgBlur" type="button" aria-pressed="true">Blur foto</button>
            <button class="btn" id="bgColorBtn" type="button" aria-pressed="false">Warna</button>
            <input type="color" id="bgColor" value="#17171c" aria-label="Pilih warna latar">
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
          <input type="range" id="gap" min="0" max="14" value="3" step="1">
          <output id="gapOut">3 px</output>
        </label>
        <div class="row" style="margin-top:10px">
          <button class="btn" id="numBtn" type="button" aria-pressed="true">Nomor urutan upload</button>
        </div>
        <p class="hint" style="margin-top:10px">Nomor di pratinjau adalah urutan upload ke Instagram. Upload nomor <b>1 dulu</b> — itu potongan kanan bawah — supaya hasil akhirnya tersusun benar di profil.</p>
      </div>

      <div class="group">
        <h2><span class="n">5</span> Unduh hasil</h2>
        <div class="seg" id="fmtSeg" role="group" aria-label="Format file">
          <button type="button" data-fmt="jpg" aria-pressed="true">JPG<small>ringan, untuk foto</small></button>
          <button type="button" data-fmt="png" aria-pressed="false">PNG<small>tajam, untuk desain</small></button>
        </div>
        <label class="slider" id="qualityRow">Kualitas JPG
          <input type="range" id="quality" min="70" max="100" value="92" step="1">
          <output id="qualityOut">92</output>
        </label>
        <button class="primary" id="zipBtn" type="button" style="margin-top:14px">Unduh semua potongan (ZIP)</button>
        <div class="tiles" id="tiles"></div>
      </div>
    </section>

    <div class="stage-col">
      <section class="panel stage" aria-label="Pratinjau">
        <div class="stage-head">
          <b>Pratinjau di grid profil</b>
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

    <section class="panel how">
        <h2>Cara upload ke Instagram supaya tersambung</h2>
        <div class="steps">
          <div class="step"><span class="n">1</span><b>Potong di sini</b><p>Atur foto sampai pas di pratinjau, lalu unduh ZIP-nya. Nama file sudah berurutan: <i>urutan-01</i>, <i>urutan-02</i>, dan seterusnya.</p></div>
          <div class="step"><span class="n">2</span><b>Upload dari nomor 1</b><p>Posting satu per satu mulai dari <i>urutan-01</i>. Instagram menaruh postingan terbaru di kiri atas, jadi potongan terakhir yang kamu upload akan jadi kiri atas — persis susunan aslinya.</p></div>
          <div class="step"><span class="n">3</span><b>Jangan di-crop lagi</b><p>Saat memilih foto di Instagram, ketuk ikon perluas (expand) supaya ukuran aslinya dipakai. Jangan zoom atau geser lagi, nanti sambungannya bergeser.</p></div>
          <div class="step"><span class="n">4</span><b>Posting berurutan</b><p>Selesaikan semua potongan tanpa diselingi postingan lain. Kalau diselingi, grid-nya akan pecah dan tidak tersambung.</p></div>
        </div>
        <p class="note"><b>Kenapa 3:4?</b> Grid profil Instagram sekarang berbentuk potret 3:4, bukan kotak 1:1 lagi. Potongan 1080 × 1440 px tampil utuh di grid tanpa terpotong tepinya, jadi sambungan antar postingan terlihat mulus seperti contoh yang kamu kirim. Pilihan 4:5 tetap disediakan kalau kamu lebih peduli tampilan di feed — tapi di grid profil, sisi kiri-kanannya akan sedikit terpotong.</p>
    </section>
  </div>
</div>

<div class="mobilebar">
  <button class="primary" id="zipBtnMobile" type="button">Unduh semua potongan (ZIP)</button>
</div>

<script src="{{ asset('js/splitfeed.js') }}" defer></script></body></html>
