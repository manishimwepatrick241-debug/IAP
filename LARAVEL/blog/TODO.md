# Fix Laravel "could not find driver" error

## Steps:
- [x] Edit php.ini to enable `pdo_sqlite`, `sqlite3`, `mbstring` extensions
- [ ] Create database/database.sqlite
- [ ] Restart PHP server (`php artisan serve`)
- [ ] Run `php artisan migrate`
- [ ] Test POST /register endpoint
- [ ] [Optional] Hash passwords in UserController (security)

Current: Step 3 - User restart server & run php artisan migrate
