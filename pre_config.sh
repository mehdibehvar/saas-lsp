#!/bin/bash

function password_generator {
  local length="${1:-24}"  # Default password length is 24 characters

  # Define character sets
  local lowercase="abcdefghijklmnopqrstuvwxyz"
  local uppercase="ABCDEFGHIJKLMNOPQRSTUVWXYZ"
  local numbers="0123456789"

  # Combine all character sets
  local all_chars="${lowercase}${uppercase}${numbers}"
 

  # Randomly select characters from the combined set
  local password=""
  for ((i=0; i<length; i++)); do
    local random_index=$((RANDOM % ${#all_chars}))
    password+=${all_chars:$random_index:1}
  done

  echo "$password"
}

if [ ! -f ".env" ]; then
    cp .env.example .env
fi

sed -i "s|DB\_PASSWORD\=password|DB\_PASSWORD\=$(password_generator)|g" .env
