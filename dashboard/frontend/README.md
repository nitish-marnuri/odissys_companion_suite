# Frontend

This is the frontend application for a modern web project built using **React**, powered by **Vite**, and styled with **Mantine UI**. It is structured for scalability and maintainability, with clearly separated concerns for routing, API integration, and UI components.

---

## Getting Started

### Prerequisites

- Node.js (version 18 or later)
- npm or yarn

### Installation

```bash
npm install
```

### Run the Development Server

```bash
npm run dev
```

Starts the Vite development server with hot module replacement enabled.

### Build for Production

```bash
npm run build
```

Generates a production-optimized build in the `dist/` folder.

### Preview Production Build

```bash
npm run preview
```

Locally serves the built production app.

### Linting

```bash
npm run lint
```

Runs ESLint to ensure code quality and consistent style.

---

## Project Structure

### `src/`

- **`api/`**
  - `client.js`: Axios instance with a reusable `apiRequest` function that handles token attachment, error interception, and redirection.
  - `endpoints.js`: Centralized list of API endpoints used across the application.
  - `Services`: Contains all named request functions (e.g. `getUserProfile`) built on top of `apiRequest`.

- **`utils/`**
  - `functions`: Utility functions shared across the app (e.g. token management, date formatting, etc.).
  - `components/`: Reusable UI components such as buttons, inputs, modals, and layout helpers.
  - `constants/`: Static configuration values and enums used across the app.



- **`hooks/`**
  - Custom React hooks to encapsulate reusable logic.

- **`layout/`**
  - Contains the root UI layout (`AppLayout.jsx`). This is where the sidebar, header, and other persistent UI elements are rendered.
  - Most authenticated pages are rendered as children of this layout.



- **`views/`**
  - Each page is represented by a folder under `src/views/`.
  - Every folder contains an `index.jsx` file as the entry point for its respective page and subcomponents.
  - Auth-related pages (Login, Signup) are under `src/views/auth/`.

- **`routes/`**
  - All route definitions are in `src/Routes/routes.js`.
  - Each route is mapped to its corresponding page using the `index.jsx` exports.

---

## Tech Stack

### Frameworks & Libraries

- **React**: Component-based library for building user interfaces.
- **Vite**: Fast build tool and dev server optimized for modern frontend projects.
- **React Router DOM**: Client-side routing with nested layout support.
- **Redux**: Global state management for application-wide shared state.
- **Mantine**: React UI library used for components, notifications, modals, and theming.
- **Axios**: Used for making HTTP requests through a centralized API layer.

### Styling

- **SCSS** is supported and preferred for styles, but regular CSS can also be written inside `.scss` files.
- Uses **PostCSS** and Mantine-compatible themes.

---

## Architecture & Conventions

- All API endpoints are defined in one place (`src/api/endpoints.js`).
- All network requests use `apiRequest` from `client.js` to ensure consistency and token handling.
- Routes are defined in a centralized location (`src/Routes/routes.js`) and use `index.jsx` as entry points for each page.
- Pages are structured modularly: each under `src/views/[PageName]`, making code easy to navigate and scale.
- Layout components live under `layout/` and are responsible for the app shell (sidebar, header, etc.).
- Custom hooks are defined in `src/hooks` for reusability and clean component logic.

---

## Authentication

- All authentication pages (Login, Signup) are in `src/views/auth`.
- These pages are **not wrapped** in the main layout and are accessible without being logged in.
- Protected routes use a `requireAuth` loader that checks for a valid JWT token.

---

## Notes

- Error handling for API calls is centralized and user-friendly using Mantine's `showNotification`.
- Token handling is done via `localStorage`, and unauthorized users are redirected to `/login`.
- SCSS is used throughout the project, but standard CSS syntax is supported inside SCSS files.
- Each page’s `index.jsx` serves as the central export for its components and logic.

---

