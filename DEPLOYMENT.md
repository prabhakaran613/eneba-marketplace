# Publishing checklist

## 1. GitHub
1. Create a public repository named `eneba-marketplace` in your GitHub account.
2. From the extracted project directory run:
   ```bash
   git init
   git add .
   git commit -m "Build Eneba-style digital marketplace"
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/eneba-marketplace.git
   git push -u origin main
   ```
3. Add the actual repository URL to your submission email.

## 2. Backend hosting
Use a PHP host that supports PHP 8.1+, `pdo_sqlite`, URL rewriting, and persistent disk storage. Set the document root to `backend/public`. Confirm that `/api/products` returns JSON. If the provider uses an ephemeral filesystem, replace SQLite with its managed PostgreSQL/MySQL database before deployment.

## 3. Frontend hosting
1. Import the GitHub repository into Vercel or Netlify.
2. Set the project root to `frontend`.
3. Build command: `npm run build`.
4. Output directory: `dist`.
5. Set `VITE_API_BASE` to the public backend origin (without a trailing slash), for example `https://YOUR-BACKEND.example.com`.
6. Configure the backend CORS allowlist to the deployed frontend origin rather than `*` for a public submission.

## 4. Final smoke test
- Open the public homepage and verify all three homepage API blocks load.
- Search for a product and try a misspelling/partial name.
- Filter by platform and region; change sort order.
- Open a product and compare seller offers.
- Register, sign in, add to cart, complete simulated checkout, and confirm the generated demo keys appear in order history.
- Confirm refresh and sign-out/sign-in behavior.

## 5. AI conversation history
Export the complete ChatGPT conversation (all user prompts and assistant responses) as required by the assignment. The included `AI_CHAT_LOG.md` is a project activity summary, not a complete export of the conversation.
