# 🎮 Tic-Tac-Toe Royale Platform

A modern, real-time multiplayer gaming platform built with **Symfony 7** and **Tailwind CSS**. 

## ✨ Features
- **Zero Auth:** Join instantly by entering a nickname.
- **Remote Multiplayer:** Play against opponents on different machines.
- **Real-time Sync:** Moves and game states update automatically via AJAX polling (no refresh required).
- **Session Management:** Supports multiple simultaneous games between different player pairs.
- **Premium UI:** Dark-mode interface with glassmorphism effects.

## 🛠 Tech Stack
- **Backend:** PHP 8.2+ / Symfony 7
- **Database:** MySQL
- **Frontend:** Twig / Tailwind CSS / JavaScript (Fetch API)

## 🚀 Installation
1. Clone the repo: `git clone [https://github.com/eksajal/Task6_GameApp.git]`
2. Install dependencies: `composer install`
3. Configure `.env`: Set your `DATABASE_URL`.
4. Setup Database:
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
