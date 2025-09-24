FROM node:18-alpine

WORKDIR /app

COPY package*.json ./
RUN npm install

# Cài nodemon global
RUN npm install -g nodemon

EXPOSE 4000


CMD ["npm", "run", "dev"]
