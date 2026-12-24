# Upload package

Run:

```bash
bash prepare_upload.sh
```

The generated `upload_package/` contains only:

- `index.php`
- `config.php`
- `database.php`
- `telegram_api.php`
- `chat_handler.php`
- `moods_handler.php`
- `utils.php`
- `security.php`
- `.env.example` (safe template only)
- empty runtime directories `data/`, `Users/`, and `armof/`

It deliberately excludes:

- `.env` and all real credentials
- `settings`, `free.txt`, logs, and user data
- legacy `mood*.php`, `admin.php`, `telegram.php`, `function.php`, `connect.php`, `Run.php`, `MAKrmof.php`, and `ArMoF.php`
- diagnostic scripts and upload archives

On the server, create `.env` from `.env.example`, set `chmod 600 .env`, and run `php check_env.php` followed by `php test.php --live`.
