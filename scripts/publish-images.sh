#!/usr/bin/env bash
# Pushes the images built by `make build-runtime` and `make build-nginx` to ECR; run only by the CI publish job.
set -euo pipefail

: "${REGISTRY:?}" "${GITHUB_SHA:?}" "${GITHUB_STEP_SUMMARY:?}"

published_digest() {
  aws ecr batch-get-image --repository-name "$1" --image-ids "imageTag=$GITHUB_SHA" \
    --query 'images[0].imageId.imageDigest' --output text
}

publish() {
  local image=$1 repository=$2 digest
  local target="$REGISTRY/$repository:$GITHUB_SHA"

  digest=$(published_digest "$repository")
  # Tags are immutable, so a rerun must keep an image that is already published.
  if [[ "$digest" == None ]]; then
    docker tag "$image" "$target"
    docker push "$target"
    digest=$(published_digest "$repository")
  fi

  if [[ "$digest" != sha256:* ]]; then
    echo "::error::No digest found for $repository:$GITHUB_SHA"
    exit 1
  fi
  echo "- \`$repository@$digest\`" | tee -a "$GITHUB_STEP_SUMMARY"
}

aws ecr get-login-password | docker login --username AWS --password-stdin "$REGISTRY"

echo "### Images for \`$GITHUB_SHA\`" >> "$GITHUB_STEP_SUMMARY"
publish ledgerflow-api:ci ledgerflow-api-runtime
publish ledgerflow-web:ci ledgerflow-api-nginx
