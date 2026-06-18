# Real-Time One-to-One Chat Application

A complete, production-ready, and high-performance Real-Time One-to-One Chat Application built with **Laravel 12/13**, **MySQL**, **Laravel Breeze** (Authentication), and **Laravel Reverb** (WebSocket Server). 

This project is optimized for high code quality, clean architecture, and modern UI/UX with smooth transitions, glassmorphic accents, and fully responsive layouts.

---

## Features List

1. **Secure Authentication Module**
   - User registration, login, logout, and session management using Laravel Breeze.
   - Fully validated registration and login forms.
   - Protected authenticated routes.
2. **Premium Chat Dashboard**
   - WhatsApp Web / Messenger style side-by-side design.
   - Sticky responsive sidebar with user search.
   - Real-time online/offline status dots.
   - Unread message count badges.
   - Last message time and content previews.
3. **One-to-One Private Chat Frame**
   - Clean message bubbles (sent: right-aligned indigo, received: left-aligned white).
   - Instant message transmission with no page reloads.
   - Media file sharing (JPG, PNG, PDF up to 2MB) with inline download boxes.
   - Message seen status indicators (✓ Sent, ✓✓ Seen).
   - Real-time typing indicators ("Typing...") that disappear after 2 seconds.

---

## Tech Stack

- **Backend Framework**: Laravel 12/13
- **Database**: MySQL
- **Authentication**: Laravel Breeze (Blade/Tailwind stack)
- **Real-Time WebSockets**: Laravel Reverb & Laravel Echo
- **Styling**: Tailwind CSS
- **Interactions**: Vanilla JavaScript / AJAX

---

## How Real-Time Chat Works

1. **Broadcast Channels**:
   - **Private Channel (`chat.user.{id}`)**: Used for transmitting messages (`MessageSent`), seen state updates (`MessageSeen`), and typing status notifications (`UserTyping`) to the active chat receiver.
   - **Presence Channel (`online`)**: Monitored by Laravel Echo to instantly discover who is online, when a user joins, and when they leave, maintaining status indicators without page updates.
2. **Database Syncing & Fallbacks**:
   - When a user logs in or out, the `user_status` table is updated.
   - Active users heartbeat their presence via an AJAX request to the `PresenceController` to refresh the `last_seen` timestamp.
   - Echo's presence channel handles instantaneous transitions (green/gray dot switches).

---

## Folder Structure (Key Components)

```
app/
├── Http/
│   └── Controllers/
│       ├── ChatController.php       # Opens chats, sends messages, triggers typing/seen broadcasts
│       ├── DashboardController.php  # Handles main dashboard view and AJAX user searches
│       └── PresenceController.php   # Performs user online heartbeats in the database
├── Services/
│   └── ChatService.php              # Business logic layer for queries, storage, and state updates
├── Models/
│   ├── User.php                     # Defines user relations, properties, and avatar accessor
│   ├── Message.php                  # Handles chat messages, attachments, and seen casts
│   └── UserStatus.php               # Tracks online/offline status and last seen timestamps
├── Events/
│   ├── MessageSent.php              # Broadcasts newly created message objects
│   ├── UserTyping.php               # Broadcasts receiver's typing status (true/false)
│   └── MessageSeen.php              # Broadcasts read receipts (seen double-ticks)
database/
├── migrations/                      # Schemas for users, user_status, and messages tables
└── seeders/
    └── DatabaseSeeder.php           # Populates four test users for instant review
routes/
├── web.php                          # HTTP and AJAX routes for dashboard, chats, and statuses
└── channels.php                     # WebSocket private & presence channel authorizations
resources/
└── views/
    ├── dashboard.blade.php          # Main dashboard container, responsive views, and Echo JS orchestrator
    └── chat/
        └── partials/
            ├── contacts.blade.php   # Sidebar list (name, status, last message, unread badge)
            ├── header.blade.php     # Selected contact name, avatar, and active status
            ├── messages.blade.php   # Scrollable chat history wrapper
            └── single-message.blade.php # Single bubble format with download links & ticks
```

---

## Installation & Setup

Follow these steps to run the project locally.

### 1. Clone & Prepare Directory
Verify you are inside the directory:
```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Configure Environment `.env`
Update your database configuration in `.env`. Since the environment shares `hareshclouddb`, a `DB_PREFIX=chat_` has been preset in `.env` to isolate these tables securely.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hareshclouddb
DB_USERNAME=haresh_accuwebcloud
DB_PASSWORD="QrSY34@T$t8h"
DB_PREFIX=chat_

BROADCAST_CONNECTION=reverb
QUEUE_CONNECTION=sync
```

### 3. Run Migrations & Seeders
This will create all prefixed tables and seed four test users:
```bash
php artisan migrate
php artisan db:seed
```

### 4. Setup Public Assets
Create the symbolic link for files and avatar rendering:
```bash
php artisan storage:link
```

### 5. Install and Build Frontend Dependencies
```bash
npm install
npm run build
```

---

## Running the Application

To test the application in real-time, you need to spin up the web server, the assets compilation (for dev), and the Reverb WebSocket daemon.

1. **Start the Laravel Server**:
   ```bash
   php artisan serve
   ```
2. **Start the Reverb Server**:
   ```bash
   php artisan reverb:start
   ```
3. **Start NPM Dev Compiler** (Optional, only if editing files):
   ```bash
   npm run dev
   ```

Open two different browser sessions (e.g., normal and incognito tabs) and log in with the seeded users to test the real-time chat interface.

### Seeded Test Users
All users share the password: `password`

| Name | Email |
|------|-------|
| John Doe | `john@example.com` |
| Jane Smith | `jane@example.com` |
| Alex Rivera | `alex@example.com` |
| Sophia Chen | `sophia@example.com` |

---

## Kafka Integration (Optional)

We have implemented the **Adapter Design Pattern** to support enterprise-grade message queuing with Apache Kafka. This allows notifications to be decoupled from the HTTP request cycle.

### How it works:
1. An abstract `NotificationServiceInterface` is bound in `AppServiceProvider`.
2. When `NOTIFICATION_DRIVER=db` (default), the app uses `DbNotificationService` to broadcast directly to Reverb.
3. When `NOTIFICATION_DRIVER=kafka`, it swaps to `KafkaNotificationService`, publishing messages to a Kafka topic `chat-notifications`.

### Prerequisites to enable Kafka:
1. **System Dependencies**:
   - Install Apache Kafka & Zookeeper (or run them via Docker).
   - Install the PHP `rdkafka` extension:
     ```bash
     sudo apt-get install librdkafka-dev
     sudo pecl install rdkafka
     # Add "extension=rdkafka.so" to your php.ini file
     ```
2. **Laravel Dependencies**:
   - Install the Laravel Kafka package:
     ```bash
     composer require junges/laravel-kafka
     ```
3. **Environment Update**:
   - Update `.env`:
     ```env
     NOTIFICATION_DRIVER=kafka
     KAFKA_BROKERS=127.0.0.1:9092
     ```

