# PWA Project Documentation

---

## Project Details

**Project Name:** PWA Project for different domains  
**Technologies Used:** Laravel 12, Vue JS 3, MySQL, SSH  

---

## Overview

In this project, there are **2 types of users**:

- **Admin** — Can manage everything including Users, Servers, Domains, PWA Apps, Customers, Notifications, Facebook Pixels, Snapchat Pixels, Twitter Pixels, and Taboola Pixels created by any user.
- **Normal User** — Can manage things assigned to them via customers, including Servers, Domains, PWA Apps, Notifications, Facebook Pixels, Snapchat Pixels, Twitter Pixels, and Taboola Pixels which are directly assigned from their customer relationship.

---

## Section 1: Dashboard

![Dashboard](images/image1.png)

The **Dashboard** shows a report of the PWA Apps and its details, which can be filtered as per choice. Data is based on filters taken as keywords from Keitaro, and records are also displayed from Keitaro.

**Default Values:**
- Interval: `Today`
- App Status: `Active`

Filters can be changed and records will be displayed from Keitaro for the selected PWA apps.

**Available Interval Filters:**

| Label | Value |
|---|---|
| Today | `today` |
| Yesterday | `yesterday` |
| This Week | `last_monday` |
| Last 7 Days | `7_days_ago` |
| This Month | `first_day_of_this_month` |
| Previous Month | `previous_month` |
| Last 30 Days | `1_month_ago` |
| This Year | `first_day_of_this_year` |
| All Time | `all_time` |
| Custom Date Range | `custom_date_range` |

---

## Section 2: PWA > Servers

![Servers List](images/image2.png)

![Servers Create](images/image3.png)

**Servers** are used to manage the actual servers which can be used for different PWA Apps. Servers are mainly based on two connectivity types — **FTP** or **SSH** — which are used for writing files on the server for that PWA.

**FTP Fields:**
- Customer, Server IP, Server User, Server Password, Server Port (default: 21)

**SSH (Password) Fields:**
- Customer, Server IP, Server User, Server Password, Server Port (default: 22)

**SSH (File) Fields:**
- Customer, Server IP, Server User, SSH Key File, Server Port (default: 22)

---

## Section 3: PWA > Domains

![Domains List](images/image4.png)

![Domains Create](images/image5.png)

**Domains** are managed to have multiple domains on a single server. For example, on server `185.9.54.166`, a domain linked with it is `https://lvlupinteractive.xyz`. There can be multiple domains on one server, and PWA apps are linked to the particular domain.

**Fields:**
- Customer
- Server (created earlier)
- Domain Name
- Domain Description
- Website Type — `New` / `Existing`
  - **New** will have "Configure Server"
  - **Existing** will have "Absolute Path" on the existing server

---

## Section 4: PWA > PWA Apps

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

## Section 5: Users Section

![Users List](images/image9.png)

![Users Create](images/image10.png)

The **Users** section manages admin panel users. There are 2 types:

- **Admin** — Can manage everything in the admin side and create different users.
- **Normal Users** — Can manage servers, domains, PWA apps, customers, and pixels for which they have rights. Rights are managed through customers.

**Fields for User Creation:**
- Name, Email, Password, Confirm Password, Role

---

## Section 6: Customer Section

![Customers](images/image11.png)

The **Customers** section manages customers based on user role:

- **Admin** — Can manage any customer, including those created by other users.
- **Normal User** — Can only create or manage their own customers.

Customers are used to manage servers, domains, PWA apps, notifications, Facebook Pixels, TikTok Pixels, Snapchat Pixels, Taboola Pixels, etc.

**Fields for Admin:**
- Name, Server Username, Server Password, Keitaro Server IP, Keitaro Domain, Keitaro API Key, Description, Assign Owners (for assigning user and customer)

**Fields for Normal User:**
- Name, Server Username, Server Password, Keitaro Server IP, Keitaro Domain, Keitaro API Key, Description

---

## Section 7: Notification Section

![Notifications List](images/image12.png)

![Notifications Create](images/image13.png)

**Notifications** are used for sending scheduled or non-scheduled push notifications.

**Fields:**
- Events, Customers, PWA Apps, Users
- Title, Message, Notification Image
- Schedule — `Yes` / `No`
  - If `No` — Notification sends immediately
  - If `Yes` — Schedule for server time (Hours, Minutes, Seconds)

> Cron Job is used to send notifications to selected users at the scheduled time.

Notification logs are also maintained and can be viewed from the **"Show Stats"** option.

---

## Section 8: Facebook Pixel Section

![Facebook Pixel List](images/image14.png)

![Facebook Pixel Create](images/image15.png)

The **Facebook Pixel** section manages pixel data from Facebook campaigns received from Keitaro.

**Fields:**
- Customer, Pixel ID, Currency, CPA Value, CPL Value, Access Token

> Cron Job runs Facebook pixel in the background — checks from Keitaro with configurations from Customer and Facebook Pixel, gets records, validates them, and pushes event data to **Facebook Graph API** to store conversions (lead/sale) into the database.

---

## Section 9: Snapchat Pixel Section

![Snapchat Pixel List](images/image16.png)

![Snapchat Pixel Create](images/image17.png)

The **Snapchat Pixel** section manages pixel data from Snapchat campaigns received from Keitaro.

**Fields:**
- Customer, Pixel ID, Currency, CPA Value, CPL Value, Signup Event, Deposit Event, Access Token

> Cron Job runs Snapchat pixel in the background — checks from Keitaro, validates records, and saves `PURCHASE` or `SIGN_UP` events.

---

## Section 10: TikTok Pixel Section

![TikTok Pixel List](images/image18.png)

![TikTok Pixel Create](images/image19.png)

The **TikTok Pixel** section manages pixel data from TikTok campaigns received from Keitaro.

**Fields:**
- Customer, Pixel ID, Currency, CPA Value, CPL Value, Signup Event, Deposit Event, Access Token

> Cron Job runs TikTok pixel in the background — checks from Keitaro, validates records, and saves `CompleteRegistration` or `CompletePayment` events.

---

## Section 11: Taboola Pixel Section

![Taboola Pixel List](images/image20.png)

![Taboola Pixel Create](images/image21.png)

The **Taboola Pixel** section manages pixel data from Taboola campaigns received from Keitaro.

**Fields:**
- Customer, Pixel ID, Currency, CPA Value, CPL Value, Access Token

> Cron Job runs Taboola pixel in the background — checks from Keitaro, validates records, and saves `Lead` or `Purchase` events.

---

## Tech Stack Summary

| Technology | Usage |
|---|---|
| Laravel 12 | Backend framework |
| Vue JS 3 | Frontend framework |
| MySQL | Database |
| SSH / FTP | Server connectivity |
| Keitaro | Traffic tracking & analytics |
| Facebook Graph API | Facebook pixel conversions |
| Laravel Cron Jobs | Scheduled notifications & pixel processing |

---

*Documentation last updated: February 4, 2026*


> **Created:** April 8, 2026
> **Last Updated:** April 8, 2026
