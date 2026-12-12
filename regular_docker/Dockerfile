FROM ubuntu:24.04

ARG DEBIAN_FRONTEND=noninteractive

# Install the build dependencies and the libraries required by ttyd at runtime.
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
      build-essential cmake git ca-certificates \
      libjson-c-dev libwebsockets-dev libuv1-dev passwd && \
    rm -rf /var/lib/apt/lists/*

# Build ttyd from source.
# Pin the upstream source to a reviewed commit instead of building moving main.
ARG TTYD_COMMIT=2922cb89f518bae4d0fcf4d757a7419638fc71fc
RUN git init /ttyd && \
    cd /ttyd && \
    git remote add origin https://github.com/tsl0922/ttyd.git && \
    git fetch --depth 1 origin "${TTYD_COMMIT}" && \
    git checkout --detach FETCH_HEAD
WORKDIR /ttyd
RUN mkdir build && cd build && \
    cmake .. -DCMAKE_BUILD_TYPE=Release && \
    make -j"$(nproc)" && make install

# The terminal must never run as root. The home directory is the container's
# persistent-volume mount point and is owned by the student account.
RUN useradd --create-home --uid 10001 --user-group --shell /bin/bash student && \
    chown -R student:student /home/student && \
    chmod 0750 /home/student

WORKDIR /home/student
ENV HOME=/home/student
USER student

EXPOSE 7681
CMD ["ttyd", "-p", "7681", "-W", "-O", "bash"]
