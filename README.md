# CPIT-405 Lab 10: PHP and MariaDB

Fares Alhazmy, 2335994

This repository holds the three lab tasks and the homework (lab assignment 3): stoX, a stocks
portfolio manager written in PHP with a MariaDB database.

## Lab tasks

| Task | File |
|---|---|
| 1. Power function (recursive and iterative) | `task1-power.php` |
| 2. `Person` and `Professor` classes from the class diagram | `task2-oop.php`, `lib/` |
| 3. Show all databases (`SHOW DATABASES`) | `task3-databases.php`, `models/database.php` |

![Power function page](screenshots/task1-power.png)

![Person and Professor page](screenshots/task2-classes.png)

![List of databases](screenshots/task3-databases.png)

## Homework: stoX

Folder: `2335994_fares-cpit405-lab-assignment3/`, split into `views`, `controllers`, `models`,
`css`, `js` and `Documents`.

*The prices in these screenshots are sample values, not real market prices.*

### Dashboard

![Dashboard with summary cards, holdings table and charts](screenshots/dashboard.png)

### Search suggestions

![Search suggestions while adding a purchase](screenshots/suggestions.jpg)

### Editing a holding

![Editing a row in the table](screenshots/edit.png)

### Holding details

![Details of one holding](screenshots/holding.png)

### On a phone

<img src="screenshots/phone.png" alt="Dashboard on a phone-sized screen" width="300">

## How to run

1. Start MySQL (for example from the XAMPP Control Panel).
2. Import `2335994_fares-cpit405-lab-assignment3/Documents/db-install-statements.sql`.
3. From the repository folder, start PHP:

   ```powershell
   C:\xampp\php\php.exe -S localhost:8406
   ```

4. Open http://localhost:8406 for the lab tasks, or
   http://localhost:8406/2335994_fares-cpit405-lab-assignment3/ for stoX.

For live prices, copy `models/local.example.php` to `models/local.php` inside the homework folder
and add your Finnhub and Sahmk API keys. `local.php` is not committed.

## Documents

- [Project description, ER diagram and class diagram](2335994_fares-cpit405-lab-assignment3/Documents/project-description.pdf)
- [Project sketch](2335994_fares-cpit405-lab-assignment3/Documents/project-sketch.pdf)
