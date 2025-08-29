# Custom Group PEVB Module & Theme Setup

This repository contains:

- A **custom Drupal module** `custom_group_pevb` that provides an **Entity View Builder plugin** for Organic Groups (OG).
- A **custom Drupal theme** configured with **Tailwind CSS** for styling.

---

## 🚀 Requirements

- [DDEV](https://ddev.readthedocs.io/en/stable/)
- Node.js & npm
- Xdebug (optional, for coverage reports)

---

## ⚙️ DDEV Setup

1. Start your DDEV project:
   ```bash
   ddev start
   ```

2. Import your database (example):
   ```bash
   ddev import-db --file=db.sql.gz
   ```

3. Install dependencies:
   ```bash
   ddev composer install
   ```

---

## 🎨 Tailwind CSS Setup in Custom Theme

Your Tailwind setup lives **inside your custom theme** (e.g. `web/themes/custom/server_theme`).

### 1. Go to theme directory
```bash
cd web/themes/custom/server_theme
```

### 2. Install Tailwind & dependencies
```bash
npm install -D tailwindcss postcss autoprefixer
```

### 3. Compile CSS
```bash
npx tailwindcss -i ./src/css/style.css -o ./dist/css/output.css --watch
```

---

## 🧪 Running Tests

Kernel tests for the module are included in `custom_group_pevb/tests`.

Run tests:
```bash
ddev exec \
  env SIMPLETEST_DB="mysql://db:db@db/db" \
  vendor/bin/phpunit -c web/core \
  web/modules/custom/custom_group_pevb/tests/src/Kernel
```

With coverage:
```bash
ddev exec \
  env SIMPLETEST_DB="mysql://db:db@db/db" \
  XDEBUG_MODE=coverage \
  vendor/bin/phpunit -c web/core \
  --coverage-html web/sites/simpletest/coverage-html \
  web/modules/custom/custom_group_pevb/tests/src/Kernel
```

Open the coverage report at:
```
web/sites/simpletest/coverage-html/index.html
```

## ✅ Notes

- Place the **`db.sql.gz`** file in the project root folder.
- Store generated test **coverage reports in the project root folder** (NodeGroupTest.html).


## 🎥 Demo Video

You can check out a working demo here:
[▶ Watch Demo](./demo.mp4)


