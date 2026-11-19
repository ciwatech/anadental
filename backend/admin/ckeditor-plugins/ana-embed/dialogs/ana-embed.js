CKEDITOR.dialog.add("anaEmbedAparatDialog", function (editor) {
  var lang = editor.lang["ana-embed"];

  return {
    title: lang.aparatTitle,
    minWidth: 420,
    minHeight: 140,
    contents: [
      {
        id: "tab",
        elements: [
          {
            type: "text",
            id: "hash",
            label: lang.aparatHash,
            validate: CKEDITOR.dialog.validate.notEmpty(lang.required),
          },
          {
            type: "text",
            id: "caption",
            label: lang.title,
          },
        ],
      },
    ],
    onOk: function () {
      var hash = this.getValueOf("tab", "hash").trim();
      var caption = this.getValueOf("tab", "caption").trim();
      editor.insertHtml(CKEDITOR.plugins.anaEmbed.buildAparatHtml(hash, caption));
    },
  };
});

CKEDITOR.dialog.add("anaEmbedVideoDialog", function (editor) {
  var lang = editor.lang["ana-embed"];

  return {
    title: lang.videoTitle,
    minWidth: 420,
    minHeight: 180,
    contents: [
      {
        id: "tab",
        elements: [
          {
            type: "text",
            id: "src",
            label: lang.videoUrl,
            validate: CKEDITOR.dialog.validate.notEmpty(lang.required),
          },
          {
            type: "select",
            id: "aspect",
            label: lang.aspect,
            items: [
              [lang.aspect169, "16x9"],
              [lang.aspect916, "9x16"],
            ],
            "default": "16x9",
          },
          {
            type: "text",
            id: "caption",
            label: lang.title,
          },
        ],
      },
    ],
    onOk: function () {
      var src = this.getValueOf("tab", "src").trim();
      var aspect = this.getValueOf("tab", "aspect");
      var caption = this.getValueOf("tab", "caption").trim();
      editor.insertHtml(CKEDITOR.plugins.anaEmbed.buildVideoHtml(src, aspect, caption));
    },
  };
});