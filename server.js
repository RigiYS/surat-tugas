const express = require("express");
const app = express();
const http = require("http");
const server = http.createServer(app);
const { Server } = require("socket.io");
const io = new Server(server, {
    cors: {
        origin: "*",
    },
});

io.on("connection", (socket) => {
    socket.on("new_data", (msg) => {
        console.log(msg);
        io.emit(msg);
    });
});

server.listen(3000, () => {
    console.log("listening on *:3000");
});
