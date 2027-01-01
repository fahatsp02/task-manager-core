FROM node:20-alpine AS build
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build
FROM busybox:1.36
COPY --from=build /app/dist /app/dist
VOLUME ["/app/dist"]
CMD ["true"]
