# Section 4 PWA  PWA Apps

---

![PWA Apps List](images/image6.png)

![PWA Apps Create](images/image7.png)

**PWA Apps** convert a website into a PWA app, which can be installed on an Android device and behaves like an Android app. The main files created are `manifest.json`, `service-worker.js`, and various images.

**Source Selection:**

- **From Folder** — Fields: Upload Zip, Domain, Customer
- **From URL** — Fields: Website Type (`WordPress` / `HTML`), Domain, Customer

![PWA App Edit](images/image8.png)

### PWA App Edit Section

The edit section is used to manage a created PWA App and its sub-sections:

#### a) Domain
Displays Select Source, Website Type, and Domain.

#### b) Images
Manage images (Add/Delete) for a particular app:
- Icon Image — `192 x 192`
- Badge Image — `512 x 512`
- Image 1 — `720 x 1280`
- Image 2 — `720 x 1280`
- Image 3 — `720 x 1280`
- Image 4 — `720 x 1280`

#### c) App Settings
Saves important PWA App data:
- App Name, Author, Age, Size, Current Version
- Total Installs, Last Update Date
- Advertising, Application Launch Display
- Content Translation, Description, Updates, Ratings
- Security Description, Data Transfer, Data Encryption
- Data Collection, Data Deletion, Status

#### d) Comments Section
Manages comments via:
- **Manual** — Fields: Author, Comment Author Avatar, Comment Date, Ratings, Likes, Comment, Reply Author, Reply Author Avatar, Reply Date, Reply
- **Through CSV** — Creates comments from a CSV file

#### e) Push Notifications Section
Manages push notifications based on the PWA App.

**Fields:**
- Event, Title, Message, Notification Image
- Notification Schedule — `Yes` / `No`
 - If `No` — Send immediately
 - If `Yes` — Send on specified Hours, Minutes, Seconds

> Scheduling runs in the background via **Laravel Cron Jobs**.

---

[Back to PWA Project Documentation-version](/docs/project-9/pwa/pwa-project-documentation-version/introduction)
