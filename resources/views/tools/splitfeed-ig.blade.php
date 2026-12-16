<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width,initial-scale=1,viewport-fit=cover" name="viewport" />
    <meta content="Potong gambar untuk grid profil langsung di browser." name="description" />
    <title>SplitFeed Instagram | Ainun Ijlal Studio</title>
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
    <script defer="" src="{{ asset('js/splitfeed-ig.js') }}"></script>
</head>

<body class="split-page">@include('partials.studio-header')<main>
        <div class="wrap">
            <a class="split-back" href="{{ route('tools.index') }}"> Semua tools</a>
            <header class="top">
                <h1>SplitFeed <em>Instagram</em></h1>
                <p class="sub">Upload satu foto atau desain, potong jadi beberapa postingan yang tersambung rapi di
                    grid profil — seperti banner “COMING SOON” tiga kolom. Ukuran tiap potongan mengikuti grid Instagram
                    sekarang: <b>3:4 (1080 × 1440 px)</b>.</p>
                <p class="design-size"><span>UKURAN AWAL DESAIN</span><strong>3.240 × 1.440 px · 3 postingan</strong>
                </p>
            </header>
            <nav aria-label="Pilih platform" class="split-tabs"><a aria-current="page"
                    href="{{ route('tools.splitfeed') }}">Instagram</a><a
                    href="{{ route('tools.splitfeed.tiktok') }}">TikTok</a></nav>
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
                        <p class="hint" style="margin-top:14px">Ukuran tiap potongan:</p>
                        <div aria-label="Ukuran tiap potongan" class="seg" id="ratioSeg" role="group">
                            <button aria-pressed="true" data-h="1440" type="button">3 : 4<small>1080×1440 · grid
                                    sekarang</small></button>
                            <button aria-pressed="false" data-h="1350" type="button">4 : 5<small>1080×1350 ·
                                    feed</small></button>
                            <button aria-pressed="false" data-h="1080" type="button">1 : 1<small>1080×1080 ·
                                    lama</small></button>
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
                        <p class="hint" style="margin-top:10px">Nomor di pratinjau adalah urutan upload ke
                            Instagram. Upload nomor <b>1 dulu</b> — itu potongan kanan bawah — supaya hasil akhirnya
                            tersusun benar di profil.</p>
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
                                <div class="pf ig">
                                    <div class="bar"><span>＋</span><b>ainunijlal_ai ⌄</b><span>☰</span></div>
                                    <div class="head">
                                        <div class="pa"><img alt="Foto profil"
                                                src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAMCAgMCAgMDAwMEAwMEBQgFBQQEBQoHBwYIDAoMDAsKCwsNDhIQDQ4RDgsLEBYQERMUFRUVDA8XGBYUGBIUFRT/2wBDAQMEBAUEBQkFBQkUDQsNFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBT/wAARCACmAKYDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD8qqKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooA/bX/grv8b/+EA+A9p4Is7h4dS8YXHkymJyrJZxMrSk4xlWJVD65I6V+JbcMc8HNfan/AAVg+K0vjz9rPVNHhuS+neFLKDSYkDkxiVlE07AdA26QI2OoQA9MV8VMSSSevegAozRRQAu8gYHAr2/4V/tp/G34KaMmk+EPiDqWnaWqbYrK4SK9hhH/AEzSdHCf8BArw+jNAH6s/sR/CaP/AIKBeGvEXjf49eKNY8fHTr77BY6IdQa1tbU+WGaUQwFArNv4wAOK+Rv+Cg/7O/hz9mb9oGbw34UuHfQ72wi1SC1mlMstpvd1MLM2SQNgIJOcEZ9/Lvgv+0p8S/2e7u7ufh94tvPDzXYAuIkSOeCXAwC0MqshYDgNtyK5fx98RvEfxR8VX3iTxVrN1ruuXjBpb28kLyNjoPQADgKAFA4AAAFAHNY+faDnnGRX2/8A8E9f2Gov2kb288SeLoLmPwbYfJEIxsN1L3UHHIFfPP7NXwC1r9on4q6T4V0m3fyZJFkvboKSkEAPzMcdMjpX9A3g/wAF+Fv2evhVaaTY+Tpfhnw/Z7jJLheFQbpHPQscdTzk0AfP4/4JifAVhkeGbnH+1dsD+PpSf8OwvgH/ANCvceuftR/wr4E/aK/4KafEnxT8Wdal8BeI59C8KwSG2soIVB81ASPN/wCBYB/GuS8B/wDBRz41WPjPRLnWPGl1qGkR3kRu7aQAb4yQGzQB9Kft8f8ABP3wR8LPgdP4y+HmkT2d1pVysl4jybx5HQk15D/wSU8U6Do/7Qd3o2p2kEt9qti0On3rgb43HJ2E9Dj096/X66stH+NHwrkjfZd6P4k0znPIMckeVz9Cf0r+ffVrfXf2VP2jpPJEltq3hTWBJCJAfnRJOn0Zf0NAH6sf8FF/2s4/gL8OR4e0G4hHjPXYmiRI23NaxnhnIHTIzivkv/gm3+xhP8YPEUfxK8Y20k3hbT5/MsknTLXlwD94hh8wB9c18g/Ez4r6x8d/i3deK/FDNPd6pdgyRIx2xRl/9WueijPA6V/Rr4G8GaX4H8J6Touj2UNlplnAkUEEMaoI1CgcADrxQB+H/wDwVMj+y/ti+Ko0AjRbKxQIvAA+yocfTJzivkHdgnHFfYv/AAVbAX9s3xWBwPsdj/6SR18cnrQAVd07U7nS720vLSaS3u7Z1lhmiYq0bqQVZSMEEEZyKpUobGPagD+lP9mL402/x9+A3g3xzGyC41OxT7ai8LHdpmO4UDsBKj49sGiviH/git8Tm1XwF438AXVzKzaXdx6rZxvI2EimGyQLzwN6ZwO7k96KAPy4+MHjc/Ej4seM/FZLFdb1q81JQxzgSzM4H4BgPwrkKDyTRQAUUUUAFFFOHSgBuavaRp11q2oW1nZRNPeXEiwwxIuTI7HAA/OqgHI461+ln/BK/wDY5/4SXVo/i14v08vpdg2zSLSaMOs8n/PTaeoHagD7C/4J9fsk2/7NPwrS81e2QeNNcjWbUZHAJiQgFYAewGefcV80f8FXf2xPs0cnwf8ACV8GdwH125gfoP4YdwPX1HrX15+21+09Yfsx/CK91JJUbxHfI1rpluG+bzGGDJj261+FPhjw34o+P/xVjsbcz6z4k16/8yaYEuSztl3Y+gyTQB6R+yH+yP4h/av8Z3Ol2FydK0azXzLzUZELIhP8A9WrP/a2/Zf1b9lb4kr4bvrsahZXNsLqyvgmBMmee3UGv3G/ZZ/Z20T9mz4S6V4T02KM3uxZdRvMAvc3BPzknuA2cZzgV4B/wVd+A6/Er4Dp4tsLTzda8K3H2gFUDNJbt/rAe5UHnFADv+CUXxq/4WP8Af8AhG72536v4Wn8gqzfMbdh8mc9v8a+aP8AgsT8DP8AhH/G2hfEeygIstXT7DfOqDiZeVZj6kd68W/4Jm/HT/hTf7SGmWN3cldD8TJ/Zl0pchQ+f3bEZxwQOvrX60ftp/BSH47fs7+K/D3kibUIrc31jIEDFZ4hkBe4yB+tAH89GjDOsWOf+fhOB9Qa/qL08f6Bbf8AXNf5Cv5ebGGW28RW0cyFJUulV0/usCMj86/qJ07/AJB9r/1yX+QoA/CX/gq7/wAnn+Lf+vSw/wDSSOvjlupr7G/4Ku/8nn+Lf+vSw/8ASSOvjlupoAKKKKAPor9iT9olP2b/AIlaxr88jLbXujvYFVbALmaF1J/BG/M0V8+wymFNxjDr05AI/wA8H9aKAK5GCQetFOkQpIytwwJBHvTaACiiigApyDJxTa3PB3hPUPG3iPTtE0q1lvdS1CdLeCCJSSWY4/LvQB7P+xn+zBqf7T3xbsNFijeDQrQrc6pe7MrHEpztzjq3Sv3llm8JfAD4ZlxHbaF4Y0GzCxocIFRIwAo46kAD615v+xl+zBpn7MXwisdEWKKbxBeRrNqt2FBMkpHKA+inPFfAn/BVH9sMeNvEMvwq8L3pbQdNkzq89vIcXEoONgIOGAOc0AfKf7Wf7S2tftPfGHUPEDyzx6SkrQ6Rp6Fv3EHSPC9nIxnAGTX6Xf8ABML9jcfCXwdF8Q/FenBfFusRj7HFLGM2duw3AjjKMwPOMV8if8E0/wBj6T40eNx448UWTr4P0OQFFePIvJ85AXjkA1+qP7Un7QGifs0fCPUvEd+0ZuFha20+yQhWllIwoVfRePpQB8//APBQn9uZf2e/7G8JeFLmJ/Fl1cxXF9sOVtrYMCQeeCwr6m8I63ovx6+DNjqMbJc6P4j0ldwPzYMi4dT7gnH1Ffzk/Ef4ia38UvGuseJ9euGvNU1CZp5mZywUbiQgz/CucAe1frL/AMEfvjgPFvwr1r4fX0+7UNBuPtFkjtlmt3PzH8GzQB+YXxo8Aap8Afjdrfh7fNaXOi6iHsmDEMVDExuD9AOa/fD9lr4u2vxz+BHhLxYHSSe5s0W7QH7k6qFdSPx71+f3/BZP4G/YtX8N/FHTrYiG4zpuouq4CuOY3Y+/Srn/AARs+Ngz4m+Gd7PsLj+0rBWc43dHAHbtQB8r/ty/BBvgn+1ZqtpBEYtH1S+XUbAKuF2O6syj6bu1fvrp/GnWoHOI1H6CvgP/AIK5/BlvEfwu0X4kadbrNqXhe7QXGFHNu7Dkn0BABr6g/ZQ+NMHx5+AvhTxVHIr381osN6in7l0igSDH+9mgD8hf+CrnP7Z/iz/rzsf/AEkjr44PWvsf/gq5z+2d4s/687H/ANJI6+OD1oAKKKKAJlDMgUEj27f55oqa1ikuRsjIRgM7sfpwM9x/nFFAHpP7T/gI/C/9on4j+GPs32aKw167W2iwABbtKXgP4xMh/GvKq/QX/gsX8Jz4V+P+meNIYitl4p09VlkVePtFuFjIJ9Snl1+fbY3HHIzQAlFFOHQUAPjTeOADgdPX6V+uH/BKb9jpfDelJ8W/FdiBqt6nl6NbTxgmGPGfO5GQSMYPvXyB/wAE9P2Sbn9pD4qW99qdvJH4M0R1ub6528SyA5WJTjueor9q/ib8QvDnwD+F2o6/qssGnaLo9oUiiA2iQhcRxoB9AMCgD5+/4KKfter+zl8MZNH0O6Q+NtdVobRN+WtIiMNIeeDzx0r8f/2d/gZ4j/aZ+LeneHNMWSaS7mE97fyEsIYgcyMzep570z44fFzxH+098Yr7xHdrPdX+qTiK0sEJOxC22OJRn0x0r9nv2Cv2SLL9mP4WW82pQxy+MNWRZ9SugMGLIBEIJ52jOPfFAHsvgHwN4W/Z4+FlpoemCLS9A0Sz3PNJtTIRPnlc9CzYzz3NfiD+3V+1feftPfFi4n06SaHwfo7Pa6XbFsqyhiDOQOBuwD7Zr7G/4Ki/tW3l/er8D/A0zz3948a6rLZ87ixwsAIPBHRh617n+xj+wf4S+EvwhsV8a+H9O1nxTqaJc3rXkIl8jcoIh5JHGcHHcUAfhWUKnaW6cY5/wr6I/YL+NcnwM/aR8M6rLO0el6g/9m3ykkKY5DgE8dm6V+5X/DN3wv8A+hF0Ee32Nf8AGnxfs6/DOGWOWPwRosUsbBlcWq9jkd+xoAyP2nfhLYfH34CeK/C5CytfWfnWc2ASJkG+N1yOpAxn0NfhF+zv8S9T/Z3/AGgvDniCdWtJNK1Fbe+gLFB5RfbKrY/hHp0r+jSO2ihtUiRAscYCqqr0AGBj8K/Cn/gpv8ER8Jf2jNR1OxtzBoniJTqERQDaJCcyJweBk9D6UAftT428MaP8YvhbqWivsu9I1+waJH6qUkTKN+eDX56f8Eu/G1/8Jvir4/8AgR4kme3ntLyV7ZJWKlpEchtn1xnjrmvoP/gmb8a/+Ft/s1aVZXNz5ms+G8aVcAtl9gAEbH3IGefWvmr9v/QL39mr9sDwJ8bNGjZbDU5ovtyxjahkjIDqcYB3g7jnqaAPnP8A4KtEn9s3xVnqbOx6f9ekdfHJ619af8FONfs/E/7V+tavp8gmsb/TNMuoJAc7ke0jI/TFfJZG0kelABRRSque+PegD7O/4Jifs+6f8evit4nh1mxt73SdN0Mu/wBrgWVFne4iEeAwPOxZOfrRX2x/wRx+Ez+Ef2fdX8Z3duEu/FWot9ndgQTa2+Y16+snm/XAooA9W/4KSfAST46fs0az/Zto114k8Ot/bGmrHGHkcoMSxrnkboyx46lVr8BHC7iVPGeM+lf1PzwpPGyOodHyrI/KkdCMV+Bf/BQv9lyT9m/46aidOsxD4N8QyPqOitEoWOFScy2wA4XYxwo/u7cCgD5SrsPhb8ONW+K3jjR/C+iWzXN9qEyxDaP9WpPzMfoK5BwN7YORng4xWx4Y8Xax4L1OPUtB1S80jUYwQt1YzvDKueuHQhh+dAH9Fn7N3wN0H9m/4RaX4S00xxyW8Ylvb3IBnnPLsT374z2r8qv+CnP7XjfGbx8/gbw/eOfCWgTMJdjnbc3Kkq2R0YAjjrXynJ+0N8TJonik8f8AiQxuMFTqk5DDGMH5+Rjsa4Bpmdy7MSxO7cTzmgD9Mv8AglT+yN/a2pp8X/Fll5llZsRottMoy8v/AD2wfTqDX23+2x+1Rpn7M/wlvdQjuoZfEt+rW+m2yMCxYjBf2xX4U6R8dfiJoFhbWOmeOPEOn2dqmyCC11KaNIlxjCgMAOPSsbxZ8QvEvjma3k8Q69qOuPbrtiOoXTzGMei7icUAQav4u1bWvE934hvNQml1q6uHuprsud7SsxYtuznqSa3D8a/HbMWbxZrLMccm8kP/ALNXEkluSaaetAHb/wDC6PHf/Q26yP8At+k/xpP+Fz+O+v8AwlusZ9ft0n+NcTmjNAHdQ/GTxu0yeZ4v1lVJw7C7clVOASOfSv0V8J/8EzLD9oTwJ4d8Vt8Y9X1exvLYTW6XarJ5W9QxUbicdea/LTzDhVzx6dq7HQPjN488K6bHp2j+Mde0vTozlLSz1CWKJT6hFYAH3xQB+237HH7EJ/ZL13XLqx8bXOt6dqsSrLZyxpGgYdGGD17Zro/2+/gxD8b/ANnHxDp9vHHJrGnL/aFi3yllZOSF9CR6frX4bH9on4oY/wCSheJ//BtP/wDF0p/aH+JzqyP8QPEzKylcHVbggqRgj7/T26UAcz4r8Wat4rvLV9Xkea5sbWKwjMgwUiiQRohz/dVQMe1YBHJ5xXr3wI/Zm+IP7TPiH7B4P0eS7CPuu9Rn/d20IJGSznjPPSvunRv+CRXw98E2Ec/xZ+M8Ok3BUM8Fg9vZIvHIDzls/XbRuB+XGPz9K6n4beAtU+KHjfQfCeh2/wBo1nWL2Oyt17AuQNxH91RuZj2HNfpTN/wSy/Z/8bRPB8P/AI6yXOpYxGk+oWF+pbtkRBD+VerfsN/8E4NR/Zs+Lus+LfGGoadr7WMJtvD8tqpG0yAiWdkP3G2/IOSQCecUbAfa3wy+HumfCv4feHPCOjL5em6JYQWEHyhSyxoF3sBwWYgsT3JJorqByBRQAbRkn1rw/wDa9/Zn0n9qP4P6j4YvCtvrNsTeaPqDDm1ulUhTn+633WGe+e1e400oD1/lQB/L1448D638OvFep+G/EenTaXrWnTtb3FrNGVKspIJHqCRwehHNc+a/cv8A4KIfsIw/tJaC/i7whDFD8RNMhwEOAuqQr/yxc4zvAHyk8dq/EXV9HvNC1K807UbWWwv7WZoJ7a4UpJE68MjKQCCCMfUUAZpOaKVhtYjng96SgAozRRQAUUUUAFFFFABRRRQAV65+zB+z/q37SPxg0XwbpqmKG4bzb26wStvbry7EjoSOn1ryOv1K/wCCROi2vgn4OfGX4sTxo89hGbOJnUcLb2/nuM9RnfHmgDrP2pv2p/D/AOxR4PtPgj8ELW00/W7K2SLUdVhhV2tXZMb3x9+d+WJPIY9sV+YviTxXrXjXWJ9U1/VLzWdTmdnkur+dppWYnJOWJPUmjxT4l1Dxn4o1PXNVnkutT1K6kvLieVy7tI7FmOTk5yTzXS/Df4b69r3ivw8B4d1C90u6vIEYpZyeVJH5gDZYDBXHbpWqViDi0nuLK5jnilkhuIzuSRGKup9VPBH4V95/sO/8FIPEPw91rTPBnxL1SfXPCMzJa22p3LGW409mwEDOxLOh4wM/KPSuE/4KH/AhfBf7SGpad4F8GTab4e+xWkkcOk2Lm33+WDIQFGAfU18iTwyW0uyRGjlVuVYEMrZ9+QR780fEB/Txb3cV5Ak0Ekc0Mih45EcMrqRkEEdQeo9qK+WP+CafxMvPiZ+yh4d/tKU3F7ocsmjF5CWYxxEeVkn0jKj6AUVkWfVtFFFADSme5r47/bc/4J6+G/2mbS48SaALfw98RI48LfCMeVqG0cRzgYy2MASHJHA6V9jU0rnPp6UAfzF/Ez4TeKvg74uuvDnjLQ7rQdYg5NtcIRuUnh0PR1PYgke9cey4Y4OcV/Sz8c/2cvAX7RfhVtC8c6HDqkSjNteqNl1aN/eilHK+46HuDX5M/tM/8En/AIh/CiS71fwDu8feGEZn8qFQupW6c4DRfdkwOrJycZwKAPgojrRV7UdLutIv5rK9tpbS9gcxzQTIyvGwOCpUgEEEYqkVIJBGDnGKAEooxRQAUUUYoAKKXbx1oK460AGPev1W/wCCWVwnjf8AY8+OPw+t336lNLdzRxIPmYXFikS49fmhx+Ir81Ph/wDDfxP8T9cg0XwnoN74g1WchVt7GAyEe7H7qj3Jr9e/+Cbn7DXj79m3WdR8X+L9ZttNk1iwW3l8MWf70rghkaaTONy88LkAluaAPyFuI57S8linjMU8LlJEbgqwOCD+NfXHwI/4KIfGHwYPBfgXT9Q05vD9nJb6fHDLp0fmeQXCgFz6Duetd5/wUg/Ye1H4d+MtT+JfgvTnn8I6pKZ7+1s4izadOxLO4QfwMScDGFHFfBEEzQSxSKDE8bB0IypQg5BBPQ579a2+Ik/Ur9vP9vP4qfAT4/XvhLwjfadbaJBZ20o+0WKTszyRgt8x5HJr8xPEviG98Va/qOs6g6vf39zJd3LhQgaSRiznA6fMTxRr/iTVPFWpvqOsajd6tqDqFe7vZnnmIAwAWYlsAdq9k/ZO/ZQ8T/tPeOrXT7C2lsfDlpIsupavLGVjhjB5RScBi3p2otyAfp7/AMEn/Ct34d/ZTtr+8ieA6xqt1eRLINu6IbY1YZ9fLNFfWPgnwXpPw98I6P4a0O1Wz0jSrWO0toVA4RFCgkjqTjJPckmisSjdooooAKKKKACk2+9FFAHl3xk/Zg+F/wAfbNofHHg3TdZuCoVNQEfk3kYHQLOmJAPbdj2r4h+KH/BFbwtqj3dx8P8AxxfaJK7l47DWoFuoEBOdokTa4A6DO4+pNFFAHwx+0V+w143/AGcUnn17WPD2oWyuQh0yadmK54JDwrj6ZP1NfN4wTyT+VFFADgAWAGcnvmp4rRriQopAYcHNFFAH2H+zv/wTJ8bfH/RLPWYfFHh7RtKuYo598n2ia4VGUMPkCBc4P978a+3PhR/wRx+FPhR4bvxlq+q+OLpB89uW+xWhYd9sZ3446F+e9FFAH2v4B+GHhP4WaMmleD/Dml+G9OUAfZ9MtEgDEDGX2gF29WbJPUkmum246cUUUAR3FrFdQSQzxpNDIpR45F3KykYIIPUGvlv4nf8ABM/4F/EzU59SPh6fw1fTMXZtAn+zRlick+Vgp1PQACiigDm/Cn/BJ34GeHtQju72DW/EBjYMsGoX2Ij7MqKufxNfWfg/wToHw/0C10Pw1o9loWkWqhYrOwhWKNeMZwByT3J5PcmiincDaHAooopAf//Z" />
                                        </div>
                                        <div class="col"><b>Ainun Ijlal</b>
                                            <div class="st">
                                                <div><b>41</b><span>postingan</span></div>
                                                <div><b>1.148</b><span>pengikut</span></div>
                                                <div><b>334</b><span>mengikuti</span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bio"><span class="m">Kreator digital</span><br /><b>Website
                                            Freelancer</b><br />Web Developer &amp; Tech Enthusiast<br />Business
                                        Inquiries &amp; Partnership<br />CP ... <span
                                            class="m">selengkapnya</span><br /><b>🔗 linktr.ee/ainunijlal dan 4
                                            lainnya</b></div>

                                    <div class="hl">
                                        <div><i>＋</i>Baru</div>
                                        <div><img alt=""
                                                src="data:image/jpeg;base64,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" />Certificates
                                        </div>
                                        <div><img alt=""
                                                src="data:image/jpeg;base64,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" />Experience
                                        </div>
                                    </div>
                                    <div class="tabs"><span class="on">▦</span><span>▷</span><span>👤</span>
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
                <h2>Cara upload ke Instagram supaya tersambung</h2>
                <div class="steps">
                    <div class="step"><span class="n">1</span><b>Potong di sini</b>
                        <p>Atur foto sampai pas di pratinjau, lalu unduh ZIP-nya. Nama file sudah berurutan:
                            <i>urutan-01</i>, <i>urutan-02</i>, dan seterusnya.</p>
                    </div>
                    <div class="step"><span class="n">2</span><b>Upload dari nomor 1</b>
                        <p>Posting satu per satu mulai dari <i>urutan-01</i>. Instagram menaruh postingan terbaru di
                            kiri atas, jadi potongan terakhir yang kamu upload akan jadi kiri atas — persis susunan
                            aslinya.</p>
                    </div>
                    <div class="step"><span class="n">3</span><b>Jangan di-crop lagi</b>
                        <p>Saat memilih foto di Instagram, ketuk ikon perluas (expand) supaya ukuran aslinya dipakai.
                            Jangan zoom atau geser lagi, nanti sambungannya bergeser.</p>
                    </div>
                    <div class="step"><span class="n">4</span><b>Posting berurutan</b>
                        <p>Selesaikan semua potongan tanpa diselingi postingan lain. Kalau diselingi, grid-nya akan
                            pecah dan tidak tersambung.</p>
                    </div>
                </div>
                <p class="note"><b>Kenapa 3:4?</b> Grid profil Instagram sekarang berbentuk potret 3:4, bukan kotak
                    1:1 lagi. Potongan 1080 × 1440 px tampil utuh di grid tanpa terpotong tepinya, jadi sambungan antar
                    postingan terlihat mulus seperti contoh yang kamu kirim. Pilihan 4:5 tetap disediakan kalau kamu
                    lebih peduli tampilan di feed — tapi di grid profil, sisi kiri-kanannya akan sedikit terpotong.</p>
            </section>
        </div>
        <div class="mobilebar">
            <button class="primary" id="zipBtnMobile" type="button">Unduh semua potongan (ZIP)</button>
        </div>
    </main>
</body>

</html>
