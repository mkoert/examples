FROM node:20-alpine AS base

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .

# --- Dev stage: hot-reload via nest start --watch ---
FROM base AS dev

EXPOSE 3000

CMD ["npm", "run", "start:dev"]

# --- Prod stage: build and run compiled JS ---
FROM base AS prod

RUN npm run build

EXPOSE 3000

CMD ["node", "dist/main"]
