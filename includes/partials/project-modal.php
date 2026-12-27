<!-- ================= PROJECT QUICK-VIEW MODAL ================= -->
<div class="pmodal" id="project-modal" role="dialog" aria-modal="true" aria-labelledby="pmodal-title" hidden>
  <div class="pmodal-backdrop" data-pmodal-close></div>
  <div class="pmodal-dialog glass gradient-border">
    <button type="button" class="icon-btn pmodal-close" data-pmodal-close aria-label="Close project details">
      <?= icon('x') ?>
    </button>
    <div class="pmodal-media" id="pmodal-media"></div>
    <div class="pmodal-body">
      <div class="pmodal-head">
        <span class="eyebrow" id="pmodal-badge">Project Overview</span>
        <h3 id="pmodal-title"></h3>
      </div>
      <p class="muted" id="pmodal-desc"></p>
      <div id="pmodal-features-wrap" hidden>
        <p class="eyebrow muted mt">Key Highlights</p>
        <ul class="checks" id="pmodal-features"></ul>
      </div>
      <div class="langs" id="pmodal-tech"></div>
      <div class="pmodal-actions" id="pmodal-actions"></div>
    </div>
  </div>
</div>
