# LAN - Linux Access Node

**Linux Access Node** is an educational platform designed to give students access to Linux terminals through Docker containers. This project aims to provide an environment where students can practice Linux commands and concepts directly from a web interface. It's especially useful for courses in computer networks and systems administration, where hands-on experience with Linux is essential for mastering key skills.

## Key Features

- **Web-based Linux terminals**: No installation required, accessible through a browser.
- **Authentication and user management**: Each student has their own account, ensuring personalized and secure access.
- **Persistent progress**: Student progress is saved inside the Docker container, allowing them to continue where they left off.
- **Scalable infrastructure**: The system runs on a cluster of computers, utilizing old hardware to provide cost-effective resources.
- **Hands-on learning**: Students can practice networking and Linux fundamentals in a real-world environment.

## Installation

### Prerequisites

- Docker:
```bash
apt-get update
apt-get install docker

```
- Docker Compose:
```bash
apt-get install docker-compose
```

### Build the image
You'll need to create an image called ttyd-test, wich will be the one Docker Compose will use. Firstly get to the folder containing the Dockerfile:
```bash
cd /LAN/regular-docker/
```
Then just build it:
```bash
sudo docker build -t ttyd-test .
```

## Using LAN

### Docker Compose
It's pretty simple, just get to the docker_compose folder
```bash
cd /LAN/docker_compose/
```
and docker compose up
```bash
docker compose up -d
```
Wait the containers finish loading and then you can test it at your local network, the default ports are 7681 and 7682
```
localhost:7681
```

### Regular Docker

Usually we use something like this

```bash
docker run -d --name random-name -p 6969:7681 ttyd-test
