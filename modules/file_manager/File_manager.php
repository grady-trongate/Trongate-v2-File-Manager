<?php
class File_manager extends Trongate {

    // -- Public endpoints ------------------------------------------------

    /**
     * Display paginated list of files.
     */
    public function manage(): void {
        $this->gatekeeper();

        $search_query = $_GET['search_query'] ?? '';
        $search_column = $_GET['search_column'] ?? '';

        $limit = $this->get_limit();
        $offset = $this->get_offset();

        $rows = $this->model->get_all_files(
            $limit, $offset, $search_query, $search_column
        );
        $total = $this->model->count_all_files(
            $search_query, $search_column
        );

        $data['rows'] = $rows;
        $data['total'] = $total;
        $data['limit'] = $limit;
        $data['offset'] = $offset;
        $data['search_query'] = $search_query;
        $data['search_column'] = $search_column;
        $data['num_rows'] = count($rows);
        $data['view_module'] = 'file_manager';
        $data['view_file'] = 'manage';

        $this->templates->admin($data);
    }

    /**
     * Display the upload form.
     */
    public function create(): void {
        $this->gatekeeper();

        $data['view_module'] = 'file_manager';
        $data['view_file'] = 'create';
        $this->templates->admin($data);
    }

    /**
     * Process file upload submission.
     */
    public function submit(): void {
        $this->gatekeeper();

        $this->validation->set_rules(
            'doc_name', 'Document Name',
            'required|min_length[2]|max_length[255]'
        );

        $this->validation->set_rules(
            'userfile', 'File',
            'allowed_types[pdf,txt,csv,doc,docx,xls,xlsx,zip]'
            . '|max_size[10240]'
        );

        $result = $this->validation->run();

        if ($result === true) {
            $doc_name = strip_tags(post('doc_name'));

            $config['destination'] = 'modules/file_manager/files';
            $config['upload_to_module'] = true;
            $config['make_rand_name'] = true;

            $file_info = $this->file->upload($config);

            $data['doc_name'] = $doc_name;
            $data['file_name'] = $file_info['file_name'];
            $data['file_path'] = $file_info['file_path'];
            $data['file_size'] = $file_info['file_size'];
            $data['file_type'] = $file_info['file_type'];

            $this->model->insert_file($data);

            set_flashdata(
                'The file was successfully uploaded.'
            );
            redirect('file_manager/manage');
        } else {
            $data['view_module'] = 'file_manager';
            $data['view_file'] = 'create';
            $this->templates->admin($data);
        }
    }

    /**
     * Display file details.
     */
    public function show(): void {
        $this->gatekeeper();

        $update_id = segment(3, 'int');

        if ($update_id === 0) {
            $this->not_found();
            return;
        }

        $data = $this->model->get_file_by_id($update_id);

        if ($data === false) {
            $this->not_found();
            return;
        }

        $data['headline'] = 'File Details';
        $data['update_id'] = $update_id;
        $data['back_url'] = $this->get_back_url();
        $data['view_module'] = 'file_manager';
        $data['view_file'] = 'show';

        $this->templates->admin($data);
    }

    /**
     * Download a file.
     */
    public function download(): void {
        $this->gatekeeper();

        $update_id = segment(3, 'int');

        if ($update_id === 0) {
            $this->not_found();
            return;
        }

        $data = $this->model->get_file_by_id($update_id);

        if ($data === false) {
            $this->not_found();
            return;
        }

        $file_path = $data['file_path'];

        if (file_exists($file_path)) {
            $this->file->download($file_path);
        } else {
            show_error(
                'The requested file could not be found on the server.'
            );
        }
    }

    /**
     * Display confirm delete page.
     */
    public function confirm_delete(): void {
        $this->gatekeeper();

        $update_id = segment(3, 'int');
        $data = $this->model->get_file_by_id($update_id);

        if ($data === false) {
            $this->not_found();
            return;
        }

        $data['headline'] = 'Delete File';
        $data['cancel_url'] = BASE_URL
                           . 'file_manager/show/' . $update_id;
        $data['form_location'] = str_replace(
            '/confirm_delete',
            '/submit_confirm_delete',
            current_url()
        );
        $data['update_id'] = $update_id;
        $data['view_module'] = 'file_manager';
        $data['view_file'] = 'confirm_delete';

        $this->templates->admin($data);
    }

    /**
     * Process delete confirmation.
     */
    public function submit_confirm_delete(): void {
        $this->gatekeeper();

        $update_id = segment(3, 'int');
        $data = $this->model->get_file_by_id($update_id);

        if ($data === false) {
            $this->not_found();
            return;
        }

        // Delete from filesystem first
        $file_path = $data['file_path'];
        if (file_exists($file_path)) {
            $this->file->delete($file_path);
        }

        // Then delete from database
        $this->model->delete_file($update_id);

        set_flashdata(
            'The file record was successfully deleted.'
        );
        redirect('file_manager/manage');
    }

    // -- Public helpers (blocked from URL) ------------------------------

    /**
     * Verify admin session.
     */
    public function gatekeeper(): void {
        block_url('file_manager/gatekeeper');
        $this->module('trongate_administrators');
        $this->trongate_administrators->_gatekeeper();
    }

    /**
     * Get pagination limit from URL segment 4.
     */
    public function get_limit(): int {
        block_url('file_manager/get_limit');
        $limit = segment(4, 'int');
        return ($limit > 0) ? $limit : 10;
    }

    /**
     * Get pagination offset from URL segment 5.
     */
    public function get_offset(): int {
        block_url('file_manager/get_offset');
        $offset = segment(5, 'int');
        return ($offset > 0) ? $offset : 0;
    }

    /**
     * Build back URL preserving search parameters.
     */
    public function get_back_url(): string {
        block_url('file_manager/get_back_url');
        $search_column = $_GET['search_column'] ?? '';
        $search_query = $_GET['search_query'] ?? '';
        $url = 'file_manager/manage';
        if ($search_query !== '') {
            $url .= '/' . rawurlencode($search_query)
                  . '/' . rawurlencode($search_column);
        }
        return BASE_URL . $url;
    }

    /**
     * Render a "not found" page.
     */
    public function not_found(): void {
        block_url('file_manager/not_found');
        $data['view_module'] = 'file_manager';
        $data['view_file'] = 'not_found';
        $this->templates->admin($data);
        die();
    }

}
