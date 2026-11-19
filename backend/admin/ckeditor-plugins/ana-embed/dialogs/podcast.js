CKEDITOR.dialog.add("anaEmbedPodcastDialog", function (editor) {
  var lang = editor.lang["ana-embed"];

  return {
    title: lang.podcastTitle,
    minWidth: 420,
    minHeight: 160,
    contents: [
      {
        id: "tab",
        elements: [
          {
            type: "text",
            id: "src",
            label: lang.audioUrl,
            validate: CKEDITOR.dialog.validate.notEmpty(lang.required),
          },
          {
            type: "text",
            id: "title",
            label: lang.title,
            "default": "پادکست آنادنت",
          },
        ],
      },
    ],
    onOk: function () {
      var src = this.getValueOf("tab", "src").trim();
      var title = this.getValueOf("tab", "title").trim() || "پادکست آنادنت";
      editor.insertHtml(CKEDITOR.plugins.anaEmbed.buildPodcastHtml(src, title));
    },
  };
});