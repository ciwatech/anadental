/**
 * CKEditor — آپارات، ویدیو، پادکست (خروجی HTML هم‌خوان با نسخهٔ استقرار)
 */
(function () {
  function escAttr(value) {
    return String(value || "")
      .replace(/&/g, "&amp;")
      .replace(/"/g, "&quot;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;");
  }

  function normalizeMediaSrc(src) {
    src = String(src || "").trim();
    if (src === "") return "";
    if (/^https?:\/\//i.test(src)) return src;
    if (src.charAt(0) === "/") return src;
    return "/" + src.replace(/^\/+/, "");
  }

  if (!CKEDITOR.plugins.anaEmbed) {
    CKEDITOR.plugins.anaEmbed = {};
  }
  var builders = CKEDITOR.plugins.anaEmbed;
  Object.assign(builders, {
    buildPodcastHtml: function (src, title) {
      var safeSrc = escAttr(normalizeMediaSrc(src));
      var safeTitle = escAttr(title || "پادکست آنادنت");
      return (
        '<figure class="ana-embed ana-embed--podcast" contenteditable="false" data-ana-embed="podcast">' +
        '<div class="ana-podcast">' +
        '<div aria-hidden="true" class="ana-podcast__glow">&nbsp;</div>' +
        '<div class="ana-podcast__shell">' +
        '<div class="ana-podcast__art"><span aria-hidden="true" class="ana-podcast__art-fallback">🎙</span></div>' +
        '<div class="ana-podcast__body">' +
        '<div class="ana-podcast__meta"><strong class="ana-podcast__title">' +
        safeTitle +
        "</strong></div>" +
        '<div class="ana-podcast__controls">' +
        '<button aria-label="پخش و توقف" class="ana-podcast__play" type="button"></button>' +
        '<div class="ana-podcast__timeline">' +
        '<input aria-label="جلو و عقب" class="ana-podcast__seek" max="100" min="0" step="0.1" type="range" value="0" />' +
        '<div class="ana-podcast__times"><span class="ana-podcast__cur">۰:۰۰</span><span class="ana-podcast__dur">۰:۰۰</span></div>' +
        "</div></div>" +
        '<audio class="ana-podcast__audio" preload="metadata" src="' +
        safeSrc +
        '">&nbsp;</audio>' +
        "</div></div></div></figure>"
      );
    },

    buildAparatHtml: function (hash, caption) {
      var h = escAttr(hash.replace(/[^a-zA-Z0-9_-]/g, ""));
      var src =
        "https://www.aparat.com/video/video/embed/videohash/" +
        encodeURIComponent(h) +
        "/vt/frame";
      var cap = caption
        ? '<figcaption class="ana-embed__caption">' + escAttr(caption) + "</figcaption>"
        : "";
      return (
        '<figure class="ana-embed ana-embed--aparat" contenteditable="false" data-ana-embed="aparat">' +
        '<div class="ana-embed__ratio ana-embed__ratio--16x9">' +
        '<iframe class="ana-embed__iframe" src="' +
        escAttr(src) +
        '" title="آپارات" allowfullscreen="allowfullscreen" loading="lazy"></iframe>' +
        "</div>" +
        cap +
        "</figure>"
      );
    },

    buildVideoHtml: function (src, aspect, caption) {
      var ratio = aspect === "9x16" ? "ana-embed__ratio--9x16" : "ana-embed__ratio--16x9";
      var mod = aspect === "9x16" ? " ana-video--9x16" : " ana-video--16x9";
      var cap = caption
        ? '<figcaption class="ana-embed__caption">' + escAttr(caption) + "</figcaption>"
        : "";
      return (
        '<figure class="ana-embed ana-video' +
        mod +
        '" contenteditable="false" data-ana-embed="video">' +
        '<div class="ana-embed__ratio ' +
        ratio +
        '">' +
        '<video class="ana-video__el" controls preload="metadata" playsinline src="' +
        escAttr(normalizeMediaSrc(src)) +
        '"></video>' +
        "</div>" +
        cap +
        "</figure>"
      );
    },
  });

  CKEDITOR.plugins.add("ana-embed", {
    requires: "dialog",
    lang: "fa",
    icons: "anaembedpodcast,anaembedaparat,anaembedvideo",
    init: function (editor) {
      var lang = editor.lang["ana-embed"];
      var allowed =
        "figure(!ana-embed)[data-ana-embed,contenteditable];" +
        "div[class]; span[class]; strong; button[type,aria-label,class];" +
        "input[type,class,aria-label,min,max,step,value];" +
        "audio[src,preload,class]; video[src,controls,preload,playsinline,class];" +
        "iframe[src,title,allowfullscreen,loading,class]; figcaption(!ana-embed__caption)";

      editor.addCommand("anaEmbedPodcast", {
        allowedContent: allowed,
        exec: function (ed) {
          ed.openDialog("anaEmbedPodcastDialog");
        },
      });
      editor.addCommand("anaEmbedAparat", {
        allowedContent: allowed,
        exec: function (ed) {
          ed.openDialog("anaEmbedAparatDialog");
        },
      });
      editor.addCommand("anaEmbedVideo", {
        allowedContent: allowed,
        exec: function (ed) {
          ed.openDialog("anaEmbedVideoDialog");
        },
      });

      editor.ui.addButton("AnaEmbedPodcast", {
        label: lang.podcast,
        command: "anaEmbedPodcast",
        toolbar: "insert,20",
      });
      editor.ui.addButton("AnaEmbedAparat", {
        label: lang.aparat,
        command: "anaEmbedAparat",
        toolbar: "insert,21",
      });
      editor.ui.addButton("AnaEmbedVideo", {
        label: lang.video,
        command: "anaEmbedVideo",
        toolbar: "insert,22",
      });
    },
  });
})();