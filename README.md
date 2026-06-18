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

---

## Message Delivery Status System

We have implemented a WhatsApp-like real-time message delivery status system using Laravel 12, MySQL, and Laravel Reverb.

### Message Status Lifecycle

1. **`sending`**: The sender submits a message in the chat form. A grey clock icon is shown beside the message immediately using optimistic UI rendering.
2. **`sent`**: The server saves the message to the MySQL database. The client replaces the temporary bubble with the saved message bubble, showing a single checkmark icon (`status: 'sent'`).
3. **`delivered`**: The recipient's device receives the message.
   - If the recipient is online, the message is received via the WebSocket channel, and the client sends an API request to mark it as delivered.
   - If the recipient was offline, when they log in or heartbeat their status as online, all pending undelivered messages are marked as delivered.
   - The sender's screen updates in real-time to show double grey checkmarks (`status: 'delivered'`).
4. **`seen`**: The recipient opens the conversation.
   - The messages are marked as seen/read in the database.
   - A `MessageSeen` broadcast is sent to the sender.
   - The sender's screen updates in real-time to show blue double checkmarks (`status: 'seen'`).

### Technical Implementation

- **Database**: Added a `status` column to the `messages` table defaulting to `sent` via a migration.
- **Boot Syncing**: Implemented model boot event listeners on `Message.php` to sync the new `status` column automatically with the existing `is_read`, `is_seen`, and `is_delivered` boolean flags for backward compatibility.
- **Service Layer**: Decoupled the delivery marking logic in `ChatService@markMessagesAsDeliveredForUser` to prevent logic duplication.
- **Controllers**:
  - `PresenceController` heartbeats check if the user is coming online and updates their pending messages to delivered status.
  - `DashboardController` index updates offline messages to delivered when loading the page.
- **Broadcasting**: Included `status` in the `MessageSent` broadcast payload.

---

## Real-Time Typing Indicator

We have implemented a real-time typing indicator system similar to WhatsApp or Slack, supporting both direct (one-to-one) chats and group chats.

### Features

1. **Direct and Group Chats**: Displays typing status indicators in active direct chats as `"Typing..."` and in group chats specifying the active member's name as `"Name is typing..."`.
2. **Multiple Simultaneous Typers**: Intelligently handles multiple people typing at once in a group chat (e.g., `"John and Jane are typing..."` or `"Multiple people are typing..."`) using a local state tracking map to prevent race conditions.
3. **Throttled Broadcasting & Debouncing**:
   - Sends a typing state start signal (`is_typing: true`) immediately when a user starts typing.
   - Prevents sending duplicate start events while typing continues.
   - Automatically detects inactivity and dispatches a stop signal (`is_typing: false`) after 2 seconds of silence.
4. **Active Participants Only**: Typing indicators are displayed only to users actively viewing the chat room.

### Technical Implementation

- **Broadcasting Event (`UserTyping.php`)**: Added `$senderName` and `$groupId` (nullable) to the `UserTyping` event. It broadcasts on the recipient's private channel (`chat.user.{id}`).
- **Backend Controllers**:
  - `ChatController@sendTyping`: Updates direct typing broadcasts to pass the sender's authenticated name.
  - `ChatController@sendGroupTyping`: Authenticates membership and loops through all other group members to broadcast the typing status on their respective private channels.
- **Routing**: Added a POST endpoint `/chat/group/{groupId}/typing` for triggering group typing statuses.
- **Frontend Tracking State**:
  - Added a global `activeTypers` JS object mapping conversation keys (e.g., `user-1`, `group-3`) to `Set` objects of typing user names.
  - Updates this map when receiving typing event broadcasts and updates the UI in real-time.
  - Instantly refreshes the typing indicator text when the user switches between conversations in the sidebar.

---

## Real-Time User Presence System

We have implemented a real-time user status monitoring system that tracks when users are online or offline, and stores their last seen timestamps.

### Features

1. **Automatic Status Detection**:
   - Updates status to online when a user logs in.
   - Updates status to offline when a user logs out.
   - Updates status to offline when a user closes their browser window/tab (via `beforeunload` beacon heartbeats).
   - Constantly refreshes the `last_seen` timestamp in the database.
2. **Dynamic UI Indicators**:
   - Shows a green status dot beside active users in the sidebar user list, direct chat header, and group members list.
   - Shows a gray status dot for offline users.
   - Shows active status as `"Active now"` in the header.
   - Shows inactive status as `"Last seen [time] ago"` or `"Last seen just now"` in the header.
3. **Broadcasting Status Changes**:
   - Dispatches a `UserPresenceChanged` event across the private channel `presence.status` when status changes occur.
   - Clients instantly receive the event and update visual indicators in real-time.

### Technical Implementation

- **Database**: Uses the `user_status` table containing `is_online` and `last_seen` columns, maintaining compatibility and avoiding redundant column definitions in the `users` table.
- **Broadcasting Event (`UserPresenceChanged.php`)**: A newly created broadcasting event that transmits status changes (user ID, online state, last seen timestamp) on the private `presence.status` channel.
- **Broadcasting Channel**: Declared the private `presence.status` channel inside `routes/channels.php` with authentication verification.
- **Controllers**:
  - `AuthenticatedSessionController.php`: Broadcasts status events during login and logout.
  - `PresenceController.php`: Broadcasts status events when heartbeats update the database status.
  - `ChatController.php`: Eager loads the `status` relationship for group members inside `getGroupDetails` to output their status.
- **Views**:
  - `contacts.blade.php`: Aligned the sidebar indicator dot ID to match the Javascript selector (`status-dot-{{ id }}`).
  - `header.blade.php`: Updates Online label to `"Active now"`.
  - `dashboard.blade.php`: Renders status dots for members inside the group details modal, subscribes to the `presence.status` socket channel, and updates status labels dynamically.

---

## Real-Time File Sharing System

We have implemented a real-time, robust file sharing system that supports uploading images, PDFs, Word documents (DOCX), ZIP archives, and video files.

### Features

1. **AJAX Pre-Upload & Progress Bar**: When a user selects a file, the system immediately begins uploading the file in the background using `XMLHttpRequest`. A progress bar displays the upload progress percentage and filename in real-time.
2. **Dynamic Preview Card**: Once uploaded, the pending file is displayed in the message input area with its corresponding file thumbnail (for images) or file icon (for docs/archives/videos) and a **Remove** button.
3. **Validation & Security**: Restricts file uploads to verified extensions (`jpg, jpeg, png, gif, webp, pdf, doc, docx, zip, mp4, webm, mov, avi, mkv`) and enforces a 20MB file size limit.
4. **HTML5 Video Player**: Videos are rendered inline inside the chat window using a clean HTML5 `<video>` player.
5. **Modern File Cards**: PDFs, Word documents, and ZIP archives are rendered as high-fidelity cards detailing the filename, file size, custom category icon, and a click-to-download button.
6. **Optimized Real-Time Broadcast**: The attachment metadata (pre-fetched upon message send) is broadcasted dynamically to group members and private receivers inside the `MessageSent` event payload (`attachment_relation`), allowing immediate and seamless real-time rendering.
7. **Complete Backward Compatibility**: Retains support for the legacy `attachment` column (stored as string path) alongside the new `attachments` table relation.

### Technical Implementation

- **Database**: Created an `attachments` table via database migration containing `message_id` (nullable foreign ID, cascading on delete), `file_name`, `file_path`, `file_size`, and `file_type`.
- **Eloquent Relationship**: Defined the `attachmentRelation` (`HasOne`) relationship on the `Message` model, and `message` (`BelongsTo`) on the `Attachment` model.
- **Service Layer**: Updated `ChatService@sendMessage` and `ChatService@sendGroupMessage` to accept `attachment_id`, linking the pre-uploaded attachment to the created message model.
- **Controllers**:
  - `ChatController@uploadAttachment`: Implements request validation, directory storage under public storage (`attachments/YYYY/MM/DD/`), and metadata creation.
  - `ChatController@sendMessage` and `ChatController@sendGroupMessage`: Accepts and validates the `attachment_id` parameter and eager-loads the relationship before returning the single-message HTML.
- **Broadcasting**: Included `attachment_relation` array payload in the `MessageSent` event, and ensured relationships are loaded using `loadMissing` inside the event constructor.
- **Views**:
  - `single-message.blade.php`: Resolves attachment details dynamically from the new relation or legacy column, displaying distinct UI elements for image zoom previews, HTML5 video players, custom audio voice notes, and categorized document cards.
  - `dashboard.blade.php`: Orchestrates the `XMLHttpRequest` file upload progress tracker, manages input states, renders temporary optimistic bubbles, and handles the incoming WebSocket `MessageSent` payload in real-time.

---

## Advanced Search System

We have implemented a high-performance advanced search system that allows users to search within message texts, user lists, and groups. It provides rich filtering capabilities, fulltext optimization, dynamic keyword highlighting, and visual jump-to-message navigation.

### Features

1. **MySQL Fulltext Search Optimization**: Uses MySQL's native `FULLTEXT` index on the `message` column of the `messages` table. The search parses multiple query words and applies prefix lookups using `BOOLEAN MODE` (`+word*`).
2. **Short Search Fallback**: Automatically falls back to standard `LIKE %query%` matching for searches under 3 characters to maintain complete usability without triggering MySQL fulltext minimum word length limitations.
3. **Advanced Query Filters**:
   - **Date Range**: Filter results to messages sent within specific start and end dates.
   - **Sender Select**: Filter results to messages sent by a specific user.
   - **Conversation Select**: Narrow search to a specific direct chat contact or group chat.
4. **Multi-Tabbed Results Interface**: Organizes results into three categorized tabs:
   - **Messages**: A paginated list of matching message text, showing the sender, conversation scope (direct or group), timestamp, and any attachments.
   - **People**: Shows users matching the search query to quickly start a new conversation.
   - **Groups**: Shows joined groups matching the search query to quickly jump to that group chat.
5. **Dynamic Keyword Highlighting**: Matched keywords are highlighted dynamically on the frontend. The raw text is escaped first to prevent XSS vulnerability, then matching keywords are wrapped in `<mark>` elements.
6. **Programmatic Jump and Pulse Flash**: Clicking "Jump to message" closes the search modal, opens the relevant direct or group conversation asynchronously, scrolls the matched message bubble into center view, and applies a CSS keyframe animation (`pulse-highlight`) to flash the message border/shadow.

### Technical Implementation

- **Database Migration**: Added a standard index on `created_at` and a `FULLTEXT` index on the `message` column in the `messages` table. During unit tests, it dynamically detects the SQLite driver and skips fulltext index generation to keep tests green.
- **Routing**: Registered the GET `/chat/search` route mapped to `ChatController@searchMessages`.
- **Backend Controller (`ChatController.php`)**:
  - Validates query inputs and security.
  - Queries messages with eager loading of `sender`, `group`, and `attachmentRelation` relationships.
  - Optimizes group message access using a pre-fetched `whereIn` array check rather than subqueries.
- **Frontend Integration (`dashboard.blade.php`)**:
  - Trigger icon added inside the sidebar search wrapper.
  - Shortcut `Ctrl + Shift + F` to open/toggle the advanced search modal.
  - Advanced search modal HTML template with filters and tab counts.
  - Dynamic JavaScript AJAX paginator and pagination handlers.
  - Async promise resolution chained in `openContactChat` to ensure message list rendering is complete before scrolling.

---

## Message-to-Task Conversion System

We have implemented an elegant and robust message-to-task conversion system in Nexora. This feature enables users to easily transform chat messages into actionable tasks, assign them to group members or direct contacts, specify priorities and deadlines, and track their progress directly within the chat interface with real-time updates.

### Features

1. **Convert to Task Action**: A "Convert To Task" option is available in the message options dropdown menu for all text messages (sent and received). Clicking it opens the task creation form with pre-populated content (title is truncated, full text goes into the description).
2. **Context-Aware Scoping**:
   - **Direct Chats**: Assignee options are limited to the current user and their direct chat contact.
   - **Group Chats**: Assignee options list all active group members fetched dynamically.
3. **Advanced Task Metadata**:
   - **Status tracking**: Cycle or update tasks between `pending`, `in_progress`, and `completed`.
   - **Priority levels**: Visually color-coded badges for `low` (blue), `medium` (amber), and `high` (rose) priorities.
   - **Deadline tracking**: Calendar date selectors with overdue indicators (overdue tasks display red labels).
4. **Programmatic Jump Link**: Tasks converted from a message feature a "View message" action link. Clicking this closes the tasks modal and instantly scrolls the chat view to focus on the original message, complete with a border/shadow pulse flash animation.
5. **Interactive List Checklist**: Task cards have toggle checkbox button selectors that let users immediately mark a task as completed or toggle it back to pending.
6. **Real-time Live Sync**: Leverages Laravel Reverb broadcasting. When a task is created, updated, or deleted, a `TaskUpdated` event is broadcasted across the participants' private user channels. Active client sessions instantly receive the event, updating tasks board items and chat header badge counts in real-time.

### Technical Implementation

- **Database schema (`tasks` table)**: Contains columns `title`, `description`, `message_id`, `group_id` (nullable), `direct_user_id` (nullable), `created_by`, `assigned_to` (nullable), `deadline` (nullable), `priority`, and `status`. Includes foreign key constraints and lookup indexes.
- **Eloquent Relationships (`Task.php`)**: Connects to `Message` (`message`), creator and assignee `User` (`creator`/`assignee`), `Group` (`group`), and direct contact `User` (`directUser`).
- **Controller Logic (`TaskController.php`)**: Handles authentication, resource constraints, authorization boundaries, and model operations before dispatching `TaskUpdated` broadcasting events.
- **Broadcasting Event (`TaskUpdated.php`)**: Dynamically resolves destination channels (`chat.user.{id}`) for all active recipients in direct or group scope and structures serialized task models.

---

## Shared Notes & Documentation System

We have implemented a Shared Notes and Documentation System in Nexora. This feature enables users to create documents (like API docs, architecture guides, and meeting minutes), format them with a rich text WYSIWYG editor, manage visibility permissions, share private notes with specific team collaborators, and track a history of versions to easily restore previous drafts.

### Features

1. **Workspace Notes Dashboard**: A clean, responsive three-pane layout mapping Notes directly alongside chats. Features quick tab selectors categorizing notes into:
   - **My Notes**: Notes created by the authenticated user.
   - **Shared**: Private notes created by other members where the current user is added as a collaborator.
   - **Team Wiki**: General workspace notes shared publicly with the entire team.
2. **Quill WYSIWYG Integration**: Embeds the official Quill theme to provide users with a clean and lightweight rich text editor supporting headings, lists, inline formatting, code-blocks, text colors, and blockquotes.
3. **Note Visibility Scopes**:
   - `private`: Visible and editable solely by the note creator and explicit collaborators.
   - `team` / `public`: Visible to all registered users, but editable only by the creator and selected collaborators to prevent vandalism.
4. **Active Collaborators Dialog**: Simple checklist popover of active workspace users allowing note owners to sync who has edit and reading access to private notes.
5. **Autosave and Dirty Ticks**: A periodic background loop checks for draft changes every 15 seconds and autosaves. The top bar displays live indicators showing saving states (`Saving...`, `Unsaved changes`, `All changes saved`).
6. **Detailed Version History**:
   - Saves automatic snapshots to `note_versions` whenever a title or content change is committed.
   - Displays a vertical chronological timeline list of draft revisions detailing edit times and the editor's username.
   - Triggers clean preview frames and one-click restorations. Restoring a version also snapshots the current active state first so users can undo the rollback.
7. **Global Search Input**: Real-time matching filter inside the sidebar instantly isolates notes matching the query.
8. **Creator-Only Deletion**: Restricts deleting notes solely to the note creator.

### Technical Implementation

- **Database Tables**:
  - `notes`: Contains `organization_id` (nullable), `created_by`, `title`, `content` (longText), and `visibility`.
  - `note_collaborators`: Pivot mapping notes to collaborator users with a unique constraint.
  - `note_versions`: Snapshot log containing `note_id`, editor `user_id`, historical `title`, `content` and timestamp.
- **Eloquent Relationships (`Note.php`)**:
  - `creator()`: `BelongsTo` creator `User`.
  - `collaborators()`: `BelongsToMany` collaborator `User` models via the `note_collaborators` pivot.
  - `versions()`: `HasMany` snapshot `NoteVersion` models sorted chronologically.
- **Controller Logic (`NoteController.php`)**:
  - `index`: Resolves categorized notes collections and all other users.
  - `store`: Handles request validation, note creation, and initial version tracking.
  - `show`: Validates access permissions before returning the note schema JSON.
  - `update`: Checks write authorizations and snapshots the previous version before applying modifications.
  - `destroy`: Strictly validates creator ownership before deleting the database records.
  - `updateCollaborators`: Manages pivot sync associations.
  - `restoreVersion`: Verifies version mapping and updates the note's active state.
- **Routing**: Registered resource route `notes` along with custom post endpoints for `/notes/{note}/collaborators` and `/notes/{note}/versions/{version}/restore` under the `auth` middleware group.
- **Views**:
  - `layouts/navigation.blade.php`: Merged main navigation links for "Chats" and "Notes" in desktop header and mobile menus.
  - `notes/index.blade.php`: Implements the sidebar search and tabs list, editor block, Quill instance hooks, collaborators picker, and version restore modal.

---

## Poll System

We have implemented an interactive Poll System in Nexora for group chats and channels. This feature allows group participants to create multi-option polls, cast/toggle votes, customize anonymous preferences, set expiration locks, and receive real-time results updates via Laravel Reverb.

### Features

1. **Integrated Poll Card rendering**: Messages containing a `poll_id` render as modern interactive Poll Cards instead of plain text, showing questions, options, percentage fills, locks, and voter avatar badges.
2. **Flexible Voting Controls**:
   - Single vote enforcement per user (using database unique indices).
   - Toggling votes (clicking the checked option or a dedicated button removes the user's vote).
   - Changing votes (clicking a different option updates the database entry and recalculates percentages).
3. **Anonymous and Public Polls**:
   - **Anonymous Polls**: Hides the voter names and avatars to ensure privacy.
   - **Public Polls**: Displays voter avatar bubbles under each option row.
4. **Locking & Expirations**:
   - Optional expiration date and time.
   - Automatically disables inputs, radio buttons, and the "Remove vote" action once the poll expires.
5. **Real-time Synchronization**:
   - Uses Laravel Reverb to broadcast a `PollUpdated` event to other group participants' private channels.
   - Listeners intercept the event and update progress bars, percentages, and voter bubbles instantly without reloading the page.

### Technical Implementation

- **Database Tables**:
  - `polls`: Contains `created_by`, `conversation_id` (maps to active `group_id`), `question`, `expires_at`, and `is_anonymous`.
  - `poll_options`: Holds options related to a specific `poll_id`.
  - `poll_votes`: Pivot table mapping `poll_id`, `option_id`, and `user_id`. Features a unique constraint on `['poll_id', 'user_id']`.
- **Eloquent Relationships (`Poll.php`, `PollOption.php`, `PollVote.php`)**:
  - `Message` has a `belongsTo` relationship with `Poll`.
  - `Poll` has options and votes relations.
  - `ChatService` eager loads these relations to display poll statistics on initial load.
- **Controller Logic (`PollController.php`)**:
  - `store`: Validates options (min 2, max 10), questions, expiry date, and creates the poll record and message wrapper inside a database transaction before dispatching notifications.
  - `vote`: Handles casting, toggling, and changing votes. Enforces validation and expiration checks.
  - `clearVote`: Removes the user's vote.
- **Broadcasting Event (`PollUpdated.php`)**:
  - Dispatches vote updates to participants on their private channels (`chat.user.{id}`).
- **Routing**:
  - `POST /chat/polls` -> `PollController@store`
  - `POST /chat/polls/{poll}/vote` -> `PollController@vote`
  - `DELETE /chat/polls/{poll}/vote` -> `PollController@clearVote`



