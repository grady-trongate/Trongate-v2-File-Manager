# Trongate v2 — File Manager Module

A complete, database-backed file management module for Trongate v2. Upload, list, search, view details, download, and delete files — all within the admin interface.

## Files

```
modules/file_manager/
  File_manager.php           (controller)
  File_manager_model.php     (model)
  views/
    manage.php               (file list with pagination)
    create.php               (upload form)
    show.php                 (file details)
    confirm_delete.php       (delete confirmation)
    not_found.php            (404 page)
```

## Database

Run `file_manager.sql` against your Trongate database to create the `file_manager` table (with sample data).

## Quick Start

1. Import the SQL file
2. Copy `modules/file_manager/` to your Trongate `modules/` directory
3. Ensure the web server can write to `modules/file_manager/files/`
4. Log in as an administrator
5. Visit `/file_manager/manage`

## Endpoints

| Method | URL | Description |
|--------|-----|-------------|
| `GET`  | `/file_manager/manage` | Paginated file list |
| `GET`  | `/file_manager/create` | Upload form |
| `POST` | `/file_manager/submit` | Process upload |
| `GET`  | `/file_manager/show/{id}` | File details |
| `GET`  | `/file_manager/download/{id}` | Download file |
| `GET`  | `/file_manager/confirm_delete/{id}` | Delete confirmation |
| `POST` | `/file_manager/submit_confirm_delete` | Process deletion |

## Allowed File Types

PDF, TXT, CSV, DOC, DOCX, XLS, XLSX, ZIP. Maximum file size: 10 MB.

## Security

- All endpoints require admin session (gatekeeper)
- Uploaded files use random 10-character filenames
- File content is scanned for malicious content via the Validation module
- Delete removes from both database and filesystem
