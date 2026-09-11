# 🗳️ Blockchain Voting System

A web-based **Blockchain Voting System** developed to provide a secure, transparent, and reliable online voting process.

The system allows students/voters to authenticate themselves, view available candidates, cast their vote only once, and maintain voting records using a blockchain-inspired structure.

---

## 📌 Project Overview

Traditional voting systems can face challenges such as duplicate voting, unauthorized access, and difficulty in maintaining transparent voting records.

The **Blockchain Voting System** addresses these challenges by combining web technologies with blockchain concepts.

The application provides separate **Admin** and **Student/Voter** functionalities. Before voting, the system verifies the voter's details and ensures that the same voter cannot cast more than one vote.

Votes are maintained in a blockchain structure where each block is connected to the previous block using hash values.

---

## 🎯 Objectives

* Develop a secure web-based voting system.
* Authenticate voters before allowing them to vote.
* Verify voter details using **USN, admission number, and name**.
* Allow each eligible voter to cast only one vote.
* Maintain voting records using blockchain concepts.
* Provide an administrative dashboard for monitoring the election.
* Display election statistics and results.

---

## ✨ Features

### 👨‍🎓 Student/Voter Module

* Student/Voter login
* Voter verification
* USN and admission-name validation
* Candidate list
* Secure vote casting
* One-vote restriction
* Vote confirmation

### 👨‍💼 Admin Module

* Admin login
* Manage candidates
* Manage voter/student information
* View election statistics
* View voting information
* Monitor election results

### 🔗 Blockchain Module

* Votes are organized into blocks.
* Each block contains voting-related information.
* Blocks are linked using hash values.
* Previous-hash and current-hash relationships help maintain record integrity.
* Blockchain records are designed to make unauthorized modification detectable.

---

## 🛠️ Technologies Used

| Technology     | Purpose                                                       |
| -------------- | ------------------------------------------------------------- |
| **HTML5**      | Structure of web pages                                        |
| **CSS3**       | Styling and responsive interface                              |
| **JavaScript** | Client-side validation and interaction                        |
| **PHP**        | Server-side application logic                                 |
| **JSON**       | Storage of blockchain, candidates, settings, and student data |
| **XAMPP**      | Local development environment                                 |
| **Apache**     | Local web server                                              |
| **VS Code**    | Development environment                                       |

---

## 🏗️ System Architecture

```text
                    ┌──────────────────┐
                    │      User        │
                    └────────┬─────────┘
                             │
                             ▼
                    ┌──────────────────┐
                    │ Login / Verify   │
                    │ Voter Details    │
                    └────────┬─────────┘
                             │
                             ▼
                    ┌──────────────────┐
                    │ Candidate List   │
                    └────────┬─────────┘
                             │
                             ▼
                    ┌──────────────────┐
                    │    Cast Vote     │
                    └────────┬─────────┘
                             │
                             ▼
                    ┌──────────────────┐
                    │ Vote Validation  │
                    └────────┬─────────┘
                             │
                             ▼
                    ┌──────────────────┐
                    │ Create Blockchain│
                    │      Block       │
                    └────────┬─────────┘
                             │
                             ▼
                    ┌──────────────────┐
                    │ Update Election  │
                    │    Statistics    │
                    └──────────────────┘
```

---

## 🔐 Voting Process

```text
1. Student opens the voting system
             ↓
2. Student enters login details
             ↓
3. System verifies voter information
             ↓
4. Eligible voter views candidates
             ↓
5. Voter selects a candidate
             ↓
6. System checks whether voter has already voted
             ↓
7. Vote is recorded
             ↓
8. Blockchain record is updated
             ↓
9. Voter is prevented from voting again
```

---

## 🔗 Blockchain Structure

Each vote is represented as a block containing information such as:

```text
Block
│
├── Block Index
├── Vote Information
├── Timestamp
├── Previous Hash
└── Current Hash
```

The `Previous Hash` connects one block to the previous block.

```text
Block 1
   │
   ▼
Block 2
   │
   ▼
Block 3
   │
   ▼
Block 4
```

This creates a chain of voting records.

---

## 📂 Project Data

The application maintains different data files for system operation, including:

```text
Blockchain
Candidates
Settings
Students/Voters
```

These files are used to maintain the application's voting and configuration data.

---

## 👥 User Roles

### Student/Voter

The student can:

* Log in
* Verify their identity
* View candidates
* Cast a vote
* Receive vote confirmation
* Vote only once

### Administrator

The administrator can:

* Log in to the admin panel
* Manage candidates
* Manage student/voter information
* View election statistics
* Monitor voting information

---

## 🚀 How to Run the Project

### Prerequisites

Install:

* [XAMPP](https://www.apachefriends.org/)
* Web browser
* Visual Studio Code

### Step 1 — Clone the Repository

```bash
git clone https://github.com/VijayalaxmiSharanagoudaPeerapur/Block-chain-Voting-System.git
```

### Step 2 — Move the Project

Copy the project folder into:

```text
C:\xampp\htdocs\
```

For example:

```text
C:\xampp\htdocs\voting
```

### Step 3 — Start XAMPP

Open **XAMPP Control Panel** and start:

```text
Apache
```

If your project configuration requires MySQL, start:

```text
MySQL
```

### Step 4 — Open the Application

Open your browser and navigate to:

```text
http://localhost/voting/
```

---

## 🧪 Main Functionalities Tested

| Functionality              | Status |
| -------------------------- | ------ |
| Admin Login                | ✅      |
| Student/Voter Login        | ✅      |
| Voter Verification         | ✅      |
| Candidate Display          | ✅      |
| Vote Casting               | ✅      |
| One-Vote Restriction       | ✅      |
| Blockchain Record Creation | ✅      |
| Election Statistics        | ✅      |
| Admin Management           | ✅      |

---

## 🔮 Future Enhancements

The project can be enhanced in the future by adding:

* Smart contract integration
* Decentralized blockchain network
* Stronger cryptographic security
* Multi-factor authentication
* Biometric voter authentication
* Cloud deployment
* Improved voter privacy
* Mobile application
* Real-time election monitoring

---

## 🎓 Learning Outcomes

Through this project, I gained practical experience in:

* Web application development
* HTML, CSS and JavaScript
* PHP server-side programming
* User authentication
* Form validation
* File-based data management
* Blockchain concepts
* Hash-based data integrity
* Admin dashboard development
* Election workflow implementation

---

## 👩‍💻 Author

**Vijayalaxmi Sharanagouda Peerapur**

Computer Science & Engineering Student

---

## 📌 Project Type

**Academic Web Technology Project**

**Domain:** Web Development + Blockchain Concepts

**Development Environment:** XAMPP / Apache

---

## ⭐ Acknowledgement

This project was developed as part of academic learning to understand web application development and the practical application of blockchain concepts in an electronic voting system.

If you find this project useful, consider giving the repository a ⭐.
