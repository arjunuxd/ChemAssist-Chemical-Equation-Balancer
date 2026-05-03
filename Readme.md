# ⚗ ChemAssist — Chemical Equation Balancer

> A web-based chemical equation balancer built with **PHP**, **MySQL**, **HTML**, and **CSS**.  
> MCA Mini Project | Single-page application | XAMPP compatible

---

## 📋 Table of Contents

- [About the Project](#about-the-project)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [File Structure](#file-structure)
- [Database Schema](#database-schema)
- [Setup & Installation](#setup--installation)
- [How to Use](#how-to-use)
- [Reaction Types Covered](#reaction-types-covered)
- [Sample Equations](#sample-equations)
- [Screenshots](#screenshots)
- [Known Limitations](#known-limitations)
- [Future Improvements](#future-improvements)

---

## 📖 About the Project

**ChemAssist** is a simple, clean, single-page web application that allows students and educators to look up balanced chemical equations from a pre-populated MySQL database.

A user enters an unbalanced equation (e.g., `H2 + O2`), submits the form, and the application returns:

- ✅ The **balanced equation** (e.g., `2H₂ + O₂ → 2H₂O`)
- 🏷 The **reaction type** (e.g., Synthesis)
- ℹ A short **description** of the reaction

If the equation is not found in the database, a helpful "not found" message is shown with usage tips.

---

## ✨ Features

| Feature | Details |
|---|---|
| 🔍 Equation lookup | Search by typing the unbalanced equation |
| ⚖ Balanced output | Displays the properly balanced equation with subscripts |
| 🏷 Reaction classification | Labels each reaction (Synthesis, Combustion, Redox, etc.) |
| 💡 Example chips | One-click example equations to try instantly |
| 📊 Browse table | View all 57 equations in the database |
| 🔎 Live filter | Filter the browse table by text or reaction type |
| 📱 Responsive design | Works on desktop, tablet, and mobile |
| 🌑 Dark theme | Professional lab-grade dark UI |

---

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3 (no frameworks) |
| Backend | PHP 8 (procedural) |
| Database | MySQL 8 via MySQLi |
| Server | Apache (XAMPP) |
| Fonts | Google Fonts — Space Mono, DM Sans |

---

## 📁 File Structure

```
chem-assist/
│
├── index.php        # Main page — form, PHP logic, results, browse table
├── db.php           # Database connection (MySQLi)
├── style.css        # Full stylesheet — dark theme, animations, responsive
├── chemistry.sql    # Database creation + 57 sample equations
└── README.md        # This file
```

> **No frameworks. No external dependencies. No admin panel.**  
> Everything runs from a single `index.php` file.

---

## 🗄 Database Schema

**Database name:** `chemistry`  
**Table name:** `equations`

| Column | Type | Details |
|---|---|---|
| `id` | INT | AUTO_INCREMENT, PRIMARY KEY |
| `input_equation` | VARCHAR(255) | Search key — e.g., `H2+O2` (UNIQUE) |
| `balanced_equation` | VARCHAR(255) | Display value — e.g., `2H₂ + O₂ → 2H₂O` |
| `reaction_type` | VARCHAR(100) | e.g., Synthesis, Combustion, Redox |
| `description` | TEXT | Short explanation of the reaction |
| `created_at` | TIMESTAMP | Auto-set on insert |

---

## ⚙ Setup & Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed (includes Apache + MySQL + PHP)
- A modern web browser

---

### Step 1 — Copy the project folder

Place the entire `chem-assist/` folder inside XAMPP's web root:

| OS | Path |
|---|---|
| Windows | `C:\xampp\htdocs\chem-assist\` |
| macOS | `/Applications/XAMPP/htdocs/chem-assist/` |
| Linux | `/opt/lampp/htdocs/chem-assist/` |

---

### Step 2 — Start XAMPP services

Open **XAMPP Control Panel** and start:
- ✅ **Apache**
- ✅ **MySQL**

---

### Step 3 — Import the database

1. Open your browser and go to:  
   `http://localhost/phpmyadmin`

2. Click **Import** in the top navigation bar.

3. Click **Choose File** and select `chemistry.sql` from the project folder.

4. Scroll down and click **Go**.

5. You should see:  
   ✅ *Import has been successfully finished.*

> The SQL file automatically creates the `chemistry` database, the `equations` table, and inserts all 57 equations.

---

### Step 4 — Configure database credentials (if needed)

Open `db.php` and update if your XAMPP setup differs:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // your MySQL username
define('DB_PASS', '');        // your MySQL password (blank by default in XAMPP)
define('DB_NAME', 'chemistry');
```

---

### Step 5 — Open the application

Visit in your browser:

```
http://localhost/chem-assist/
```

---

## 🧪 How to Use

### Balancing an Equation

1. Type an equation into the input field using standard chemical symbols.
2. Separate elements/compounds with `+` (spaces are optional and ignored).
3. Click **Balance Equation**.
4. The balanced equation, reaction type, and description appear below the form.

**Input format examples:**

| You Type | Normalised To | Result |
|---|---|---|
| `H2 + O2` | `H2+O2` | ✅ Found |
| `h2+o2` | `H2+O2` | ✅ Found (case-insensitive) |
| `CH4 + O2` | `CH4+O2` | ✅ Found |
| `xyz+abc` | `XYZ+ABC` | ❌ Not found |

> **Tip:** Click any chip in the **"Try these examples"** strip or any row in the **Browse Database** table to auto-fill the input.

---

### Browsing the Database

Scroll down to the **Browse Equation Database** section to:
- See all 57 stored equations at a glance
- Filter by typing in the search box
- Filter by reaction type using the category buttons
- Click any row to load that equation into the balancer

---

## 🔬 Reaction Types Covered

| Type | Count | Description |
|---|---|---|
| **Synthesis** | 15 | Two or more substances combine to form a single product |
| **Decomposition** | 10 | A single compound breaks down into simpler substances |
| **Single Displacement** | 11 | One element replaces another in a compound |
| **Double Displacement** | 9 | Two compounds exchange ions to form two new compounds |
| **Combustion** | 8 | A substance reacts with oxygen, releasing heat and light |
| **Neutralization** | 4 | An acid and a base react to form salt and water |
| **Redox** | 5 | Involves transfer of electrons between species |

---

## 🧫 Sample Equations

A few examples from the database:

```
H2 + O2          →   2H₂ + O₂ → 2H₂O                  [Synthesis]
CH4 + O2         →   CH₄ + 2O₂ → CO₂ + 2H₂O            [Combustion]
N2 + H2          →   N₂ + 3H₂ → 2NH₃                   [Synthesis]
CaCO3            →   CaCO₃ → CaO + CO₂                  [Decomposition]
Fe + CuSO4       →   Fe + CuSO₄ → FeSO₄ + Cu            [Single Displacement]
NaOH + HCl       →   NaOH + HCl → NaCl + H₂O            [Double Displacement]
Fe2O3 + CO       →   Fe₂O₃ + 3CO → 2Fe + 3CO₂           [Redox]
C8H18 + O2       →   2C₈H₁₈ + 25O₂ → 16CO₂ + 18H₂O     [Combustion]
```

---

## ⚠ Known Limitations

- The application performs **database lookup only** — it does not algorithmically balance arbitrary new equations.
- Equations must match a stored `input_equation` key exactly (after normalisation). Variants like `O2+H2` vs `H2+O2` are treated as different inputs.
- No user authentication or admin panel — to add new equations, insert rows directly into MySQL.
- Internet connection required on first load to fetch Google Fonts (fallback fonts apply if offline).

---

## 🚀 Future Improvements

- [ ] Algorithmic balancing engine (no database dependency)
- [ ] Admin panel to add/edit/delete equations
- [ ] Molecule visualization using SVG
- [ ] Equation history (session-based)
- [ ] Export results as PDF
- [ ] Support for ionic/net-ionic equations
- [ ] Multi-language support

---

## 👨‍💻 Project Info

| Field | Value |
|---|---|
| Project Type | MCA Mini Project |
| Language | PHP 8 (Procedural) |
| Database API | MySQLi |
| Server | Apache via XAMPP |
| UI Framework | None — pure HTML & CSS |

---

## 📄 License

This project is submitted as an academic mini project. Free to use, modify, and extend for educational purposes.

---

*Built with ⚗ and lots of periodic table references.*