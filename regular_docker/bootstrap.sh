#!/bin/bash

#!/bin/bash

for i in {1..10}; do
    PORT=$((7000 + i))
    docker run -d -p $PORT:7681 ttyd-test
    
    #docker run -d --name nginx-proxy -p 80:80 -v $(pwd)/nginx.conf:/etc/nginx/nginx.conf:ro --link my-app:my-app nginx:latest

done