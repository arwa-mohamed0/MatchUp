# MatchUp

A website that helps people meet others who share their interests.
Network and Web Programming (CNC111), Phase 2, E-JUST.
By Hana Elchennawi and Arwa Mohamed.

## How to run it with XAMPP

1. Copy the `matchup` folder into `C:\xampp\htdocs`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open <http://localhost/phpmyadmin>, choose **Import**, select `database/matchup.sql` and press **Import** (or **Go**).
4. Open <http://localhost/matchup/index.php>.

Needs PHP 8.0 or newer. If your MySQL has a password or another port, change it in `includes/config.php`.
Importing the SQL file again deletes all accounts and restores the sample data.

## Sample account

| Email | Password |
|---|---|
| demo@example.com | Match1234 |

The other sample members (salma, omar, nour, youssef, laila, karim, hoda, ziad and farida, all `@example.com`) use the same password. They are invented people.

## Folders

| Folder | What is inside |
|---|---|
| (main folder) | One PHP file for each page |
| `includes` | Shared PHP: database connection, SQL queries, validation, header, footer |
| `api` | Files that answer AJAX requests: `interests.php` in XML, the others in JSON |
| `css` | `style.css` for the design, `responsive.css` for tablets and phones |
| `js` | One file for each behaviour; `ajax.js`, `validation.js` and `members.js` are reused by several pages |
| `database` | `matchup.sql`: tables and sample data |
| `fonts` | Gabarito and Atkinson Hyperlegible, with their open licences |

## Technologies

XHTML 1.0 Strict, CSS, JavaScript, PHP (PDO), MySQL, AJAX with XML and JSON.
