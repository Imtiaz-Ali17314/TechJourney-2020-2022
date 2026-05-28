# TechJourney-2020-2022

A comprehensive record of software engineering progression, university coursework, and applied administrative applications developed between 2020 and 2022. This repository showcases academic lab exercises alongside real-world management systems custom-built for **Jamia Urwa-tul-Wusqa Lahore**, a prominent educational institution in Lahore, Pakistan.

---

## 🛠️ Technology Stack & Languages

![C++](https://img.shields.io/badge/C++-00599C?style=flat-square&logo=c%2B%2B&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Microsoft SQL Server](https://img.shields.io/badge/Microsoft_SQL_Server-CC2927?style=flat-square&logo=microsoft-sql-server&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)

---

## 📂 Core Components

The repository is structured into two main divisions: **applied administrative projects** and **academic classes**.

```
TechJourney-2020-2022/
├── Projects/                     # Applied university/administrative projects
│   ├── shobanazam/               # Discipline Department portal (Core project with database dump)
│   └── shobaNazamWithSql/        # Updated portal with hybrid MySQL + MS SQL server database integration
└── My Classes/                   # Academic coursework and learning files (2020-2022)
    ├── C++ classes/              # C++ fundamentals, notes, and a console store management system
    ├── Java script labs/         # Over 19 progressive frontend client-side interaction labs
    ├── php classes/              # 6 progressive backend development modules
    └── begnings(html)/           # Foundations of HTML markup and static styling layouts
```

---

## 🖥️ 1. Shoba Nazam (شعبہِ نظم) — Discipline Department Portal

This is the primary web application in this repository. It functions as an administrative database portal for the **Discipline Department (شعبہِ نظم)** of Jamia Urwa-tul-Wusqa.

### 🌐 Hybrid Database Integration Architecture
The system employs a dual-database architecture:
*   **External Master Database (Jamia_SMS)**: Hosted on a central Microsoft SQL Server instance. It acts as the single source of truth for active student profiles, roll codes, class allocations, and residential addresses.
*   **Local Application Database (shobanazam)**: Hosted on a local MySQL instance. It stores application-specific behavioral logs, infraction categories, and disciplinary metrics.

This division ensures that the local discipline system is lightweight, secure, and synchronized with the institution's main registry without duplicating student master details.

```mermaid
graph TD
    subgraph Client [Client Browser]
        UI[RTL Urdu Interface] <--> JS[vanilla JS Array Filter]
    end

    subgraph PHP_Backend [PHP Application Server]
        Auth[session.php / authenticate.php] --> Forms[PHP Forms / Views]
        Forms --> LocalDBConn[include.php]
        Forms --> CentralDBConn[includesql.php]
    end

    subgraph Databases [Data Storage Layers]
        LocalDBConn <-->|MySQLi Port 3306| MySQL[(MySQL DB: shobanazam)]
        CentralDBConn <-->|sqlsrv Port 1433| MSSQL[(MS SQL Server DB: Jamia_SMS)]
    end

    MySQL --- |Disciplinary Logs & Infractions| StudentRecord[Student Disciplinary Profile]
    MSSQL --- |Master Registry data| StudentRecord
```

### 📋 Detailed File Map (Shoba Nazam)
*   **Database Config**:
    *   [include.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/php/include.php): Connects to the local MySQL instance (`shobanazam`) managing the behavior records. Sets encoding to UTF-8 to support Urdu characters.
    *   [includesql.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/php/includesql.php) & [connect.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/connect.php): Manages connection overrides and fetches student profiles from the external Microsoft SQL Server (`Jamia_SMS`) database.
*   **Disciplinary Forms ([forms/](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/forms))**:
    *   [benazmiform.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/forms/benazmiform.php): Administers behavioral recording inputs linked with specific infraction types.
    *   [studentlist.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/forms/studentlist.php): Renders a comprehensive logs view listing active disciplinary files.
    *   [studata.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/forms/studata.php): Queries MS SQL Server for active student lists, serializes them to JSON, and prints the roster.
    *   [detailsform.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/forms/detailsform.php): Provides structural tools for administrative reporting.
*   **Client-Side Engine**:
    *   [studata.js](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/java/studata.js): Executes client-side searching and multi-field string filtering dynamically.

---

## 💾 Relational Database Schema (`shobanazam.sql`)

The application's MySQL database schema details are represented in [shobanazam.sql](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobanazam/database%20backup/shobanazam.sql).

### 1. `student` (Cached Local Roster)
Stores student identities matching the central Microsoft SQL Server cache:
```sql
CREATE TABLE `student` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `sname` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `fathername` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `code` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `class` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
);
```

### 2. `btype` (Behavior/Infraction Types)
Maintains categories of behavioral logs and university activities:
```sql
CREATE TABLE `btype` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
);
```
*   *Key Categories*: نماز (Prayer), ہاسٹل (Hostel), مطالعہ (Study), مباحثہ (Discussion/Debate), درس استاد محترم (Teacher's Lesson), کلاس (Class), طعام (Food/Dining), ورزش (Exercise), اسمبلی (Assembly).

### 3. `benazmi` (Disciplinary Violations Ledger)
Logs individual infractions mapped to students and behavioral types:
```sql
CREATE TABLE `benazmi` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `sid` int(50) NOT NULL,    -- References student.id
  `btid` int(50) NOT NULL,   -- References btype.id
  `detail` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `date` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
);
```

---

## 🏛️ 2. Shoba Froshgah (شعبہِ فروشگاہ) — Store ERP (C++)

Located in `My Classes/C++ classes/`, [My Project.txt](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/My%20Classes/C++%20classes/My%20Project.txt) contains a terminal-based Enterprise Resource Planning (ERP) application developed in C++ to manage multiple commercial units (Shops) operating on the Jamia campus.

```mermaid
graph TD
    Main[main] --> Dash[dashboard - Shoba Froshgah]
    Dash -->|1| Frosh[Shops - Froshgahs]
    Dash -->|2| StuM[Student Records]
    Dash -->|3| Staff[Staff Records]
    Dash -->|4| Bills[Bill Tracking]
    Dash -->|5| Acc[Account Ledgers]
    Dash -->|6| Supp[Suppliers Ledger]

    Frosh --> Kitab[Bookstore - Kitab Froshi]
    Frosh --> Cant[Canteen - Cantien]
    Frosh --> Shoe[Shoe & Uniform - Kfsh Froshi]
    Frosh --> Bakery[Bakery]
    Frosh --> Dairy[Yogurt Shop - Dahi Froshi]
    Frosh --> Fruit[Fruit Shop - Phal Froshi]

    Acc --> SAcc[Student Accounts]
    Acc --> StAcc[Staff Accounts]
    Acc --> FAcc[Shop Ledgers]
```

### ⚙️ Feature Specifications
*   **Integrated Ledgers**: Kitab Froshi (divided into Nisabi, Gair-nisabi, and Matab categories), Canteen, Shoe/Uniform Store (Kfsh Froshi), Bakery, Yogurt Shop, and Fruit Shop.
*   **Account Bookkeeping**: Monitors account numbers, total balance, and remaining balance across Students, Staff, Suppliers, and General Bookstore ledgers.
*   **Control Flow**: Utilizes nested functions, global controllers, and standard inputs to drive console menus.

---

## 📚 3. Academic Foundations (`My Classes`)

A structured record of the user's computer science progression during the 2020–2022 curriculum:

1.  **C++ classes & slides**: Lectures, documentation handouts (`Imtiaz Ali's document.docx`), structural class notes (`My Document C++ .txt`), basic functions, and university console projects.
2.  **HTML & CSS basics**: Introduction to web elements, document layouts, and styling templates inside `begnings(html)`.
3.  **Java script labs**: Interactive dynamic programming across 19 progressive, separate laboratory workspaces (`1` to `19`) focusing on event handling, dynamic HTML structures, input control, and logical operators.
4.  **php classes**: Multi-module curriculum tracking files (`class1` to `class6`) that form the foundation for database manipulation, procedural arrays, backend sessions, and variable routing.

---

## 🚀 Setup & Execution Guide

### Requirements
*   **Web Server**: Apache server with PHP 7.3+ support (e.g., XAMPP, WAMP, or IIS).
*   **Databases**:
    *   MySQL / MariaDB (for local discipline records).
    *   Microsoft SQL Server with SQL Server Authentication enabled (for Jamia SMS data access).
*   **C++ Environment**: Any C++ compiler with console support (GCC, Clang, or MSVC).

### Web Portal Installation
1.  **Database Migration**:
    *   Open phpMyAdmin or standard MySQL CLI.
    *   Create a schema named `shobanazam`.
    *   Import [shobanazam.sql](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobanazam/database%20backup/shobanazam.sql) into the database.
2.  **Configure DB Connection**:
    *   Set up MySQL credentials inside [include.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/php/include.php).
    *   Configure MS SQL Server instance IP, Port, Username, and Password in [includesql.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/php/includesql.php) and [connect.php](file:///d:/for%20CV/My%20learnings/TechJourney-2020-2022/Projects/shobaNazamWithSql/new/shobanazm/connect.php).
3.  **Deploy Application**:
    *   Copy the folder `Projects/shobaNazamWithSql/new/shobanazm` to the local web directory (e.g., `htdocs` or `www`).
    *   Access the web app via your browser at `http://localhost/shobanazm/forms/loginform.php`.

### C++ Application Compilation
Compile the console project using standard terminal environments:
```bash
g++ -o erp_system "My Classes/C++ classes/My Project.txt"
./erp_system
```
