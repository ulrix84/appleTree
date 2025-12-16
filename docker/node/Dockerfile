FROM node:20-alpine3.20
WORKDIR /app
COPY package.json .
RUN npm install && npm run build
COPY . .
#EXPOSE 4000
#CMD ["node", "app.js"]
