<div class="container">
  <h1>Upload File</h1>

  <?= form_open_upload('file_manager/submit') ?>

  <div class="form-group">
    <label for="doc_name">Document Name:</label>
    <?= form_input('doc_name', '', ['class' => 'form-control']) ?>
    <?= form_error('doc_name') ?>
  </div>

  <div class="form-group">
    <label for="userfile">Select File:</label>
    <?= form_file_select('userfile', ['class' => 'form-control']) ?>
    <?= form_error('userfile') ?>
    <p class="help-block">
      Allowed types: PDF, TXT, CSV, DOC, DOCX, XLS, XLSX, ZIP.
      Maximum size: 10 MB.
    </p>
  </div>

  <div class="form-group">
    <button type="submit" class="btn btn-primary">
      <i class="fa-solid fa-upload"></i> Upload File
    </button>
    <a href="<?= BASE_URL ?>file_manager/manage" class="btn btn-default">
      Cancel
    </a>
  </div>

  <?= form_close() ?>
</div>
