FROM ubuntu:20.04

ARG DEBIAN_FRONTEND=noninteractive

# Install dependencies
RUN apt-get update && \
    apt-get install -y build-essential cmake git libjson-c-dev libwebsockets-dev

# Clone the ttyd repository
RUN git clone https://github.com/tsl0922/ttyd.git

# Set the working directory to the source directory
WORKDIR /ttyd

# Create a build directory
RUN mkdir build

# Set the working directory to the build directory
WORKDIR /ttyd/build

# Run cmake to configure the project
RUN cmake ..

# Build and install
RUN make && make install

# Set the working directory for the application
WORKDIR /root

# Command to run the application
CMD ["ttyd", "-W", "bash"]
