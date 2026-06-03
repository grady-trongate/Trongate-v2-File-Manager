<div class="container">
  <h1>File Manager</h1>

  <p>
    <a href="<?= BASE_URL ?>file_manager/create" class="btn btn-primary">
      <i class="fa-solid fa-upload"></i> Upload New File
    </a>
  </p>

  <?php
  $pagination_data = [
      'num_rows' => $num_rows,
      'total' => $total,
      'limit' => $limit,
      'offset' => $offset,
      'search_query' => $search_query,
      'search_column' => $search_column
  ];

  echo $this->pagination->admin_pagination($pagination_data);
  ?>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Document Name</th>
          <th>File Name</th>
          <th>File Size</th>
          <th>Type</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows && count($rows) > 0): ?>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= out($row->doc_name) ?></td>
              <td><code><?= out($row->file_name) ?></code></td>
              <td><?= number_format($row->file_size) ?> bytes</td>
              <td><?= out($row->file_type) ?></td>
              <td>
                <div class="btn-group" role="group">
                  <a href="<?= BASE_URL ?>file_manager/show/<?= $row->id ?>"
                     class="btn btn-default btn-sm">
                    <i class="fa-solid fa-eye"></i> View
                  </a>
                  <a href="<?= BASE_URL ?>file_manager/download/<?= $row->id ?>"
                     class="btn btn-success btn-sm">
                    <i class="fa-solid fa-download"></i> Download
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5">No files found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
