
(function(){
  "use strict";
  var COLS = 3, BASE_W = 716, BASE_H = 312, TILE_WS = [239,238,239], TILE_XS = [0,239,477];
  var state = {
    img:null, imgW:0, imgH:0, name:"", isDemo:true,
    rows:1, scale:1, fit:"cover", zoom:1, ox:0, oy:0, rot:0,
    bgMode:"blur", bgColor:"#17171c", gap:3, showNumbers:true,
    fmt:"jpg", quality:0.92
  };
  var $ = function(id){ return document.getElementById(id); };
  var frame=$("frame"), preview=$("preview"), overlay=$("overlay");

  function masterW(){ return tileX(COLS); }
  function masterH(){ return state.rows*BASE_H*state.scale; }
  function tileW(c){ return TILE_WS[c%3]*state.scale; }
  function tileX(c){ return (Math.floor(c/3)*BASE_W+TILE_XS[c%3])*state.scale; }
  function tileH(){ return BASE_H*state.scale; }
  function effDims(){
    return (state.rot%180===0) ? {w:state.imgW,h:state.imgH} : {w:state.imgH,h:state.imgW};
  }
  function baseScale(){
    var e=effDims(), MW=masterW(), MH=masterH();
    return state.fit==="cover" ? Math.max(MW/e.w,MH/e.h) : Math.min(MW/e.w,MH/e.h);
  }
  function clampOffset(){
    if(!state.img) return;
    var e=effDims(), s=baseScale()*state.zoom;
    var dw=e.w*s, dh=e.h*s, MW=masterW(), MH=masterH();
    var maxX=Math.abs(dw-MW)/2, maxY=Math.abs(dh-MH)/2;
    state.ox=Math.max(-maxX,Math.min(maxX,state.ox));
    state.oy=Math.max(-maxY,Math.min(maxY,state.oy));
  }

  function drawScene(ctx,W,H){
    var MW=masterW(), MH=masterH(), k=W/MW;
    ctx.save();
    ctx.scale(k,k);
    // latar
    ctx.fillStyle=state.bgColor;
    ctx.fillRect(0,0,MW,MH);
    if(state.img){
      var e=effDims();
      var s=baseScale()*state.zoom;
      var covers=(e.w*s>=MW-1&&e.h*s>=MH-1);
      if(state.bgMode==="blur"&&!covers){
        var bs=Math.max(MW/e.w,MH/e.h)*1.12;
        ctx.save();
        try{ ctx.filter="blur("+Math.round(48*k+8)+"px) brightness(0.82) saturate(1.1)"; }catch(err){}
        ctx.translate(MW/2,MH/2);
        ctx.rotate(state.rot*Math.PI/180);
        ctx.drawImage(state.img,-state.imgW*bs/2,-state.imgH*bs/2,state.imgW*bs,state.imgH*bs);
        ctx.restore();
      }
      ctx.save();
      ctx.translate(MW/2+state.ox,MH/2+state.oy);
      ctx.rotate(state.rot*Math.PI/180);
      ctx.imageSmoothingEnabled=true;
      ctx.imageSmoothingQuality="high";
      ctx.drawImage(state.img,-state.imgW*s/2,-state.imgH*s/2,state.imgW*s,state.imgH*s);
      ctx.restore();
    }
    ctx.restore();
  }

  function render(){
    clampOffset();
    var MW=masterW(), MH=masterH();
    var pw=Math.max(100,Math.min(716,Math.floor(1800*MW/MH))), ph=Math.round(pw*MH/MW);
    if(preview.width!==pw||preview.height!==ph){ preview.width=pw; preview.height=ph; }
    frame.style.aspectRatio=MW+" / "+MH;
    frame.style.setProperty("--ar",(MW/MH).toFixed(4));
    drawScene(preview.getContext("2d"),pw,ph);
    renderOverlay();
    renderInfo();
    scheduleTiles();
  }

  function renderOverlay(){
    overlay.innerHTML="";
    var total=COLS*state.rows, r,c,el;
    for(c=1;c<COLS;c++){
      el=document.createElement("div"); el.className="gline";
      el.style.cssText="top:0;bottom:0;width:"+state.gap+"px;left:calc("+(tileX(c)/masterW()*100)+"% - "+(state.gap/2)+"px)";
      overlay.appendChild(el);
    }
    for(r=1;r<state.rows;r++){
      el=document.createElement("div"); el.className="gline";
      el.style.cssText="left:0;right:0;height:"+state.gap+"px;top:calc("+(r/state.rows*100)+"% - "+(state.gap/2)+"px)";
      overlay.appendChild(el);
    }
    if(state.showNumbers){
      for(r=0;r<state.rows;r++) for(c=0;c<COLS;c++){
        var pos=r*COLS+c, order=total-pos;
        el=document.createElement("div"); el.className="badge";
        el.textContent=order;
        el.title="Upload ke-"+order+" (baris "+(r+1)+", kolom "+(c+1)+")";
        el.style.left=((tileX(c)+tileW(c)/2)/masterW()*100)+"%";
        el.style.top=((r+0.5)/state.rows*100)+"%";
        overlay.appendChild(el);
      }
    }
  }

  function renderInfo(){
    var MW=masterW(), MH=masterH(), total=COLS*state.rows;
    $("sizeInfo").textContent="Total "+MW.toLocaleString("id-ID")+" × "+MH.toLocaleString("id-ID")+" px · "+total+" postingan";
    $("stageFoot").innerHTML="Total satu baris <b>"+masterW()+" × "+tileH()+" px</b>; lebar potongan mengikuti pola 239/238/239 dikali skala. "+
      (state.showNumbers ? "Angka di tengah tiap potongan adalah urutan upload-nya — mulai dari <b>1</b> (kanan bawah) sampai <b>"+total+"</b> (kiri atas)."
                         : "Aktifkan nomor urutan upload untuk melihat urutan postingnya.");
    var note="";
    if(COLS!==3) note="Grid kustom: lebar kolom mengulang pola 239/238/239 piksel dikali skala. Profil TikTok tetap menampilkan 3 kolom.";
    else if(state.scale===1) note="Persis ukuran yang kamu minta: total 716 × 312 px per baris. TikTok akan memperbesar file sekecil ini, jadi hasil bisa kurang tajam.";
    else if(state.scale===2) note="Rasio sama persis dengan 716 × 312, resolusi dua kali lipat: total 1432 × 624 px per baris. Lebih tajam saat diupload.";
    else note="Rasio sama persis dengan 716 × 312, resolusi tiga kali lipat: total 2148 × 936 px per baris. Paling tajam saat diupload.";
    $("ratioNote").textContent=note;

    var fi=$("fileinfo");
    if(state.img){
      var upscale=baseScale()>1.02;
      fi.innerHTML=(state.isDemo?"Sedang menampilkan <b>gambar contoh</b>":"Foto: <b>"+escapeHtml(state.name)+"</b>")+
        "<br>Ukuran asli "+state.imgW.toLocaleString("id-ID")+" × "+state.imgH.toLocaleString("id-ID")+" px"+
        (upscale?'<br><span class="warn">Foto lebih kecil dari bidang hasil, jadi akan diperbesar — hasil bisa kurang tajam. Kalau ada versi resolusi lebih besar, pakai itu.</span>':"");
    } else fi.textContent="";
  }
  function escapeHtml(s){ return s.replace(/[&<>"']/g,function(ch){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[ch];}); }

  /* ---------- daftar potongan ---------- */
  var tileTimer=null;
  function scheduleTiles(){
    clearTimeout(tileTimer);
    tileTimer=setTimeout(renderTiles,220);
  }
  function tileList(){
    var total=COLS*state.rows, list=[];
    for(var order=1;order<=total;order++){
      var pos=total-order, r=Math.floor(pos/COLS), c=pos%COLS;
      list.push({order:order,row:r,col:c});
    }
    return list;
  }
  function fileName(t){
    var pad=("0"+t.order).slice(-2);
    return "urutan-"+pad+"_baris"+(t.row+1)+"-kolom"+(t.col+1)+"_"+tileW(t.col)+"x"+tileH()+"."+state.fmt;
  }
  function renderTiles(){
    var box=$("tiles"); box.innerHTML="";
    if(!state.img) return;
    var mc=masterCanvas();
    tileList().forEach(function(t){
      var tc=exportTileCanvas(mc,t,96);
      var row=document.createElement("div"); row.className="tile";
      var img=document.createElement("img"); img.alt=""; img.src=tc.toDataURL("image/jpeg",0.7);
      var meta=document.createElement("div"); meta.className="meta";
      meta.innerHTML="<b>Upload ke-"+t.order+"</b><span>Baris "+(t.row+1)+" · Kolom "+(t.col+1)+" · "+fileName(t)+"</span>";
      var btn=document.createElement("button"); btn.className="dl"; btn.type="button"; btn.textContent="Unduh";
      btn.addEventListener("click",function(){ downloadTile(t); });
      row.appendChild(img); row.appendChild(meta); row.appendChild(btn);
      box.appendChild(row);
    });
  }

  /* ---------- ekspor ---------- */
  function masterCanvas(){ return null; }
  function exportTileCanvas(master,t,w){
    var ratio=w/tileW(t.col), c=document.createElement("canvas");
    c.width=w; c.height=Math.max(1,Math.round(tileH()*ratio));
    var ctx=c.getContext("2d"); ctx.scale(ratio,ratio);
    ctx.translate(-tileX(t.col),-t.row*tileH()); drawScene(ctx,masterW(),masterH());
    return c;
  }
  function tileBlob(master,t){
    return new Promise(function(resolve){
      exportTileCanvas(master,t,tileW(t.col)).toBlob(resolve, state.fmt==="png"?"image/png":"image/jpeg", state.quality);
    });
  }
  function saveBlob(blob,name){
    var url=URL.createObjectURL(blob);
    var a=document.createElement("a"); a.href=url; a.download=name;
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function(){ URL.revokeObjectURL(url); },4000);
  }
  function downloadTile(t){
    if(!state.img) return;
    tileBlob(masterCanvas(),t).then(function(b){ if(b) saveBlob(b,fileName(t)); });
  }

  // ZIP sederhana (metode store, tanpa kompresi) — tidak perlu library luar
  var crcTable=null;
  function crc32(bytes){
    if(!crcTable){
      crcTable=[];
      for(var n=0;n<256;n++){ var c=n; for(var k=0;k<8;k++) c=(c&1)?(0xEDB88320^(c>>>1)):(c>>>1); crcTable[n]=c>>>0; }
    }
    var crc=0xFFFFFFFF;
    for(var i=0;i<bytes.length;i++) crc=crcTable[(crc^bytes[i])&0xFF]^(crc>>>8);
    return (crc^0xFFFFFFFF)>>>0;
  }
  function makeZip(files){
    var enc=new TextEncoder(), chunks=[], central=[], offset=0;
    var now=new Date();
    var dosTime=((now.getHours()&31)<<11)|((now.getMinutes()&63)<<5)|((now.getSeconds()/2)&31);
    var dosDate=(((now.getFullYear()-1980)&127)<<9)|(((now.getMonth()+1)&15)<<5)|(now.getDate()&31);
    files.forEach(function(f){
      var name=enc.encode(f.name), data=f.data, crc=crc32(data);
      var lh=new DataView(new ArrayBuffer(30));
      lh.setUint32(0,0x04034b50,true); lh.setUint16(4,20,true); lh.setUint16(6,0x0800,true);
      lh.setUint16(8,0,true); lh.setUint16(10,dosTime,true); lh.setUint16(12,dosDate,true);
      lh.setUint32(14,crc,true); lh.setUint32(18,data.length,true); lh.setUint32(22,data.length,true);
      lh.setUint16(26,name.length,true); lh.setUint16(28,0,true);
      chunks.push(new Uint8Array(lh.buffer),name,data);
      var ch=new DataView(new ArrayBuffer(46));
      ch.setUint32(0,0x02014b50,true); ch.setUint16(4,20,true); ch.setUint16(6,20,true);
      ch.setUint16(8,0x0800,true); ch.setUint16(10,0,true); ch.setUint16(12,dosTime,true);
      ch.setUint16(14,dosDate,true); ch.setUint32(16,crc,true);
      ch.setUint32(20,data.length,true); ch.setUint32(24,data.length,true);
      ch.setUint16(28,name.length,true); ch.setUint32(42,offset,true);
      central.push(new Uint8Array(ch.buffer),name);
      offset+=30+name.length+data.length;
    });
    var centralSize=central.reduce(function(a,c){return a+c.length;},0);
    var end=new DataView(new ArrayBuffer(22));
    end.setUint32(0,0x06054b50,true);
    end.setUint16(8,files.length,true); end.setUint16(10,files.length,true);
    end.setUint32(12,centralSize,true); end.setUint32(16,offset,true);
    return new Blob(chunks.concat(central,[new Uint8Array(end.buffer)]),{type:"application/zip"});
  }

  function panduanText(){
    var lines=[
      "SPLIT FEED TIKTOK — PANDUAN UPLOAD",
      "=====================================",
      "",
      "Grid: "+COLS+" kolom x "+state.rows+" baris ("+(COLS*state.rows)+" postingan)",
      "Ukuran total satu baris: "+masterW()+" x "+tileH()+" px; lebar kolom mengulang pola 239/238/239 dikali skala.",
      "",
      "URUTAN UPLOAD (posting satu per satu, jangan diselingi postingan lain):"
    ];
    tileList().forEach(function(t){
      lines.push(t.order+". "+fileName(t)+"  (baris "+(t.row+1)+", kolom "+(t.col+1)+" di profil)");
    });
    lines.push("",
      "CATATAN:",
      "- Mulai dari urutan-01. TikTok menaruh postingan terbaru di kiri atas,",
      "  jadi potongan terakhir yang diupload akan menjadi kiri atas.",
      "- Upload sebagai postingan foto (Photo Mode).",
      "  Jangan crop/zoom/geser lagi.",
      "- Selesaikan semua potongan berurutan, tanpa diselingi postingan lain",
      "  dan tanpa menyematkan (pin) postingan lain di antaranya.");
    return lines.join("\n");
  }

  var zipping=false;
  function downloadZip(){
    if(!state.img||zipping) return;
    zipping=true;
    var btns=[$("zipBtn"),$("zipBtnMobile")];
    btns.forEach(function(b){ b.disabled=true; b.textContent="Menyiapkan potongan…"; });
    var master=masterCanvas(), list=tileList(), files=[];
    var chain=Promise.resolve();
    list.forEach(function(t){
      chain=chain.then(function(){ return tileBlob(master,t); }).then(function(blob){
        return blob.arrayBuffer().then(function(buf){
          files.push({name:fileName(t),data:new Uint8Array(buf)});
        });
      });
    });
    chain.then(function(){
      files.push({name:"PANDUAN-UPLOAD.txt",data:new TextEncoder().encode(panduanText())});
      saveBlob(makeZip(files),"split-feed-tiktok-"+masterW()+"x"+tileH()+"-"+COLS+"x"+state.rows+".zip");
    }).catch(function(){
      // cadangan: unduh satu per satu
      list.forEach(function(t,i){ setTimeout(function(){ downloadTile(t); },i*450); });
    }).then(function(){
      zipping=false;
      btns.forEach(function(b){ b.disabled=false; b.textContent="Unduh semua potongan (ZIP)"; });
    });
  }
  $("zipBtn").addEventListener("click",downloadZip);
  $("zipBtnMobile").addEventListener("click",downloadZip);

  /* ---------- gambar contoh ---------- */
  function makeDemo(){
    var c=document.createElement("canvas"); c.width=3240; c.height=1440;
    var x=c.getContext("2d");
    var sky=x.createLinearGradient(0,0,0,1440);
    sky.addColorStop(0,"#1d2a5e"); sky.addColorStop(.45,"#7a3b7d");
    sky.addColorStop(.72,"#e0654f"); sky.addColorStop(1,"#f7b267");
    x.fillStyle=sky; x.fillRect(0,0,3240,1440);
    // bintang
    x.fillStyle="rgba(255,255,255,.8)";
    for(var i=0;i<160;i++){
      var sx=(i*733)%3240, sy=(i*389)%620, sr=(i%3)+1;
      x.globalAlpha=.25+((i*37)%70)/100;
      x.beginPath(); x.arc(sx,sy,sr,0,7); x.fill();
    }
    x.globalAlpha=1;
    // matahari
    var sun=x.createRadialGradient(1620,1010,40,1620,1010,420);
    sun.addColorStop(0,"rgba(255,236,190,1)"); sun.addColorStop(.35,"rgba(255,196,110,.95)");
    sun.addColorStop(1,"rgba(255,150,90,0)");
    x.fillStyle=sun; x.beginPath(); x.arc(1620,1010,420,0,7); x.fill();
    x.fillStyle="#ffe9bd"; x.beginPath(); x.arc(1620,1010,190,0,7); x.fill();
    // pegunungan berlapis
    function ridge(base,amp,color,seed){
      x.fillStyle=color; x.beginPath(); x.moveTo(0,1440);
      for(var px=0;px<=3240;px+=60){
        var py=base-Math.abs(Math.sin((px+seed)/430))*amp-Math.sin((px+seed)/151)*amp*.28;
        x.lineTo(px,py);
      }
      x.lineTo(3240,1440); x.closePath(); x.fill();
    }
    ridge(1120,330,"rgba(46,32,84,.75)",300);
    ridge(1240,300,"rgba(32,24,66,.88)",1250);
    ridge(1380,240,"#171233",700);
    // teks melintasi tiga kolom
    x.textAlign="center"; x.fillStyle="#ffffff";
    x.shadowColor="rgba(0,0,0,.45)"; x.shadowBlur=26; x.shadowOffsetY=6;
    x.font="800 300px 'Plus Jakarta Sans',sans-serif";
    x.fillText("COMING SOON",1620,600);
    x.font="700 92px 'Plus Jakarta Sans',sans-serif";
    x.fillStyle="#ffe9bd";
    x.fillText("s e b u a h   c e r i t a   a k a n   d i m u l a i",1620,760);
    x.shadowBlur=0; x.shadowOffsetY=0;
    x.font="600 54px 'Plus Jakarta Sans',sans-serif";
    x.fillStyle="rgba(255,255,255,.85)";
    x.fillText("gambar contoh — upload fotomu untuk mengganti",1620,1345);
    return c;
  }
  function setImage(img,w,h,name,isDemo){
    state.img=img; state.imgW=w; state.imgH=h; state.name=name; state.isDemo=!!isDemo;
    state.zoom=1; state.ox=0; state.oy=0; state.rot=0;
    syncZoomUI(); render();
  }
  $("demoBtn").addEventListener("click",function(){
    var d=makeDemo(); setImage(d,d.width,d.height,"gambar contoh",true);
  });

  /* ---------- upload ---------- */
  var fileInput=$("file"), drop=$("drop");
  drop.addEventListener("click",function(){ fileInput.click(); });
  fileInput.addEventListener("change",function(){
    if(fileInput.files[0]) loadFile(fileInput.files[0]);
    fileInput.value="";
  });
  function loadFile(file){
    if(!file||!/^image\//.test(file.type)) return;
    if(window.createImageBitmap){
      createImageBitmap(file,{imageOrientation:"from-image"}).then(function(bmp){
        setImage(bmp,bmp.width,bmp.height,file.name,false);
      }).catch(function(){ loadViaImg(file); });
    } else loadViaImg(file);
  }
  function loadViaImg(file){
    var url=URL.createObjectURL(file), img=new Image();
    img.onload=function(){ setImage(img,img.naturalWidth,img.naturalHeight,file.name,false); };
    img.src=url;
  }
  ["dragenter","dragover"].forEach(function(ev){
    document.addEventListener(ev,function(e){ e.preventDefault(); drop.classList.add("over"); });
  });
  ["dragleave","drop"].forEach(function(ev){
    document.addEventListener(ev,function(e){ e.preventDefault(); drop.classList.remove("over"); });
  });
  document.addEventListener("drop",function(e){
    var f=e.dataTransfer&&e.dataTransfer.files&&e.dataTransfer.files[0];
    if(f) loadFile(f);
  });
  document.addEventListener("paste",function(e){
    var items=e.clipboardData&&e.clipboardData.items;
    if(!items) return;
    for(var i=0;i<items.length;i++){
      if(items[i].type.indexOf("image")===0){ loadFile(items[i].getAsFile()); break; }
    }
  });

  /* ---------- kontrol ---------- */
  function segWire(id,attr,fn){
    var box=$(id);
    box.addEventListener("click",function(e){
      var btn=e.target.closest("button"); if(!btn) return;
      box.querySelectorAll("button").forEach(function(b){ b.setAttribute("aria-pressed",b===btn?"true":"false"); });
      fn(btn.dataset[attr]);
    });
  }
  function setGrid(cols, rows) {
    var oldW=masterW(),oldH=masterH(); COLS=cols; state.rows=rows;
    state.ox*=masterW()/oldW; state.oy*=masterH()/oldH;
    $("customCols").value=cols; $("customRows").value=rows;
    render();
  }
  segWire("rowsSeg","rows",function(v){
    if(v==="custom") { $("customGrid").hidden=false; return; }
    $("customGrid").hidden=true; setGrid(3,parseInt(v,10));
  });
  $("applyGrid").addEventListener("click",function(){
    var cols=Number($("customCols").value), rows=Number($("customRows").value);
    if(!Number.isInteger(cols)||!Number.isInteger(rows)||cols<1||cols>6||rows<1||rows>12||cols*rows>24){
      $("gridMessage").textContent="Masukkan 1–6 kolom, 1–12 baris, maksimal 24 potongan."; return;
    }
    $("gridMessage").textContent=cols===3?"Grid diterapkan. Profil asli menampilkan 3 kolom.":"Grid diterapkan. Profil Instagram dan TikTok tetap menampilkan 3 kolom.";
    setGrid(cols,rows);
  });
  segWire("ratioSeg","h",function(v){
    var old=state.scale; state.scale=parseInt(v,10);
    state.ox*=state.scale/old; state.oy*=state.scale/old;
    render();
  });
  segWire("fitSeg","fit",function(v){
    state.fit=v; state.zoom=1; state.ox=0; state.oy=0;
    $("bgRow").hidden=(v!=="contain");
    syncZoomUI(); render();
  });
  segWire("fmtSeg","fmt",function(v){
    state.fmt=v;
    $("qualityRow").style.display=(v==="jpg")?"flex":"none";
    renderTiles();
  });

  var zoomInput=$("zoom");
  function syncZoomUI(){
    zoomInput.min=(state.fit==="cover")?100:40;
    zoomInput.value=Math.round(state.zoom*100);
    $("zoomOut").value=Math.round(state.zoom*100); $("zoomOut").min=zoomInput.min;
  }
  zoomInput.addEventListener("input",function(){
    state.zoom=parseInt(zoomInput.value,10)/100;
    $("zoomOut").value=zoomInput.value;
    render();
  });
  $("gap").addEventListener("input",function(){
    state.gap=parseInt(this.value,10);
    $("gapOut").value=state.gap;
    renderOverlay();
  });
  $("quality").addEventListener("input",function(){
    state.quality=parseInt(this.value,10)/100;
    $("qualityOut").value=this.value;
  });

  function linkNumber(numberId, rangeId) {
    var field=$(numberId), range=$(rangeId);
    field.addEventListener("change", function(){
      var value=Number(field.value);
      if(field.value.trim()==="" || !Number.isFinite(value)) value=Number(range.value);
      value=Math.max(Number(range.min),Math.min(Number(range.max),Math.round(value)));
      range.value=value; field.value=value;
      range.dispatchEvent(new Event("input", {bubbles:true}));
    });
  }
  linkNumber("zoomOut","zoom"); linkNumber("gapOut","gap"); linkNumber("qualityOut","quality");
  $("numBtn").addEventListener("click",function(){
    state.showNumbers=!state.showNumbers;
    this.setAttribute("aria-pressed",state.showNumbers?"true":"false");
    renderOverlay(); renderInfo();
  });
  $("centerBtn").addEventListener("click",function(){ state.ox=0; state.oy=0; render(); });
  $("rotateBtn").addEventListener("click",function(){
    state.rot=(state.rot+90)%360; state.ox=0; state.oy=0; render();
  });
  $("resetBtn").addEventListener("click",function(){
    state.zoom=1; state.ox=0; state.oy=0; state.rot=0; syncZoomUI(); render();
  });
  $("bgBlur").addEventListener("click",function(){
    state.bgMode="blur";
    this.setAttribute("aria-pressed","true"); $("bgColorBtn").setAttribute("aria-pressed","false");
    render();
  });
  $("bgColorBtn").addEventListener("click",function(){
    state.bgMode="color";
    this.setAttribute("aria-pressed","true"); $("bgBlur").setAttribute("aria-pressed","false");
    render();
  });
  $("bgColor").addEventListener("input",function(){
    state.bgColor=this.value;
    if(state.bgMode!=="color") $("bgColorBtn").click(); else render();
  });

  /* ---------- geser & cubit di pratinjau ---------- */
  var pointers=new Map(), lastPinch=0;
  frame.addEventListener("pointerdown",function(e){
    frame.setPointerCapture(e.pointerId);
    pointers.set(e.pointerId,{x:e.clientX,y:e.clientY});
    if(pointers.size===2){
      var p=[...pointers.values()];
      lastPinch=Math.hypot(p[0].x-p[1].x,p[0].y-p[1].y);
    }
  });
  frame.addEventListener("pointermove",function(e){
    if(!pointers.has(e.pointerId)) return;
    var prev=pointers.get(e.pointerId);
    var dx=e.clientX-prev.x, dy=e.clientY-prev.y;
    pointers.set(e.pointerId,{x:e.clientX,y:e.clientY});
    var scale=masterW()/frame.clientWidth;
    if(pointers.size===1){
      state.ox+=dx*scale; state.oy+=dy*scale;
      render();
    } else if(pointers.size===2){
      var p=[...pointers.values()];
      var d=Math.hypot(p[0].x-p[1].x,p[0].y-p[1].y);
      if(lastPinch>0){
        var minZ=(state.fit==="cover")?1:0.4;
        state.zoom=Math.max(minZ,Math.min(3,state.zoom*d/lastPinch));
        syncZoomUI();
      }
      lastPinch=d;
      state.ox+=dx*scale/2; state.oy+=dy*scale/2;
      render();
    }
  });
  ["pointerup","pointercancel"].forEach(function(ev){
    frame.addEventListener(ev,function(e){ pointers.delete(e.pointerId); lastPinch=0; });
  });
  frame.addEventListener("wheel",function(e){
    e.preventDefault();
    var minZ=(state.fit==="cover")?1:0.4;
    state.zoom=Math.max(minZ,Math.min(3,state.zoom*(e.deltaY<0?1.07:0.93)));
    syncZoomUI(); render();
  },{passive:false});

  /* ---------- mulai ---------- */
  var demo=makeDemo();
  setImage(demo,demo.width,demo.height,"gambar contoh",true);
  if(document.fonts&&document.fonts.ready){
    document.fonts.ready.then(function(){
      if(state.isDemo){ var d=makeDemo(); state.img=d; render(); }
    });
  }
})();
