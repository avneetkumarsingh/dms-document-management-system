# Section 10 TikTok Pixel Section

---

![TikTok Pixel List](images/image18.png)

![TikTok Pixel Create](images/image19.png)

The **TikTok Pixel** section manages pixel data from TikTok campaigns received from Keitaro.

**Fields:**
- Customer, Pixel ID, Currency, CPA Value, CPL Value, Signup Event, Deposit Event, Access Token

> Cron Job runs TikTok pixel in the background — checks from Keitaro, validates records, and saves `CompleteRegistration` or `CompletePayment` events.

---

[Back to PWA Project Documentation-version](/docs/project-9/pwa/pwa-project-documentation-version/introduction)
