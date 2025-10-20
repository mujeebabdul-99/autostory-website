#!/bin/bash

# AutoStory Image Setup Script
# This script organizes vehicle images into proper folders

echo "Setting up vehicle images..."

# Base directories
BASE_DIR="/Users/User/Desktop/mini projects/assessment/autostory"
ASSETS_IMG="$BASE_DIR/assets/images"
CONTEXT_IMG="$BASE_DIR/.context/images"

# Create vehicle image directories
VEHICLE_IDS=(1785 1783 1780 1779 1777 1776 1774 1773)

for vid in "${VEHICLE_IDS[@]}"; do
    mkdir -p "$ASSETS_IMG/$vid"
    echo "Created directory: $ASSETS_IMG/$vid"
done

# Copy icon and graphic files
echo "Copying icons and graphics..."
cp "$CONTEXT_IMG"/*.png "$ASSETS_IMG/" 2>/dev/null
cp "$CONTEXT_IMG"/about.jpeg "$ASSETS_IMG/" 2>/dev/null
cp "$CONTEXT_IMG"/purchase.jpg "$ASSETS_IMG/" 2>/dev/null

# Copy sample vehicle images (using available numbered images)
echo "Copying vehicle images..."

# For vehicle 1785 (Nissan Qashqai) - copy first 35 images
for i in {0..34}; do
    if [ -f "$CONTEXT_IMG/$i.jpg" ]; then
        cp "$CONTEXT_IMG/$i.jpg" "$ASSETS_IMG/1785/$i.jpg"
    fi
done

# For vehicle 1783 (VW Passat) - copy images 0-34 with -2 suffix
for i in {0..34}; do
    if [ -f "$CONTEXT_IMG/$i-2.jpg" ]; then
        cp "$CONTEXT_IMG/$i-2.jpg" "$ASSETS_IMG/1783/$i.jpg"
    elif [ -f "$CONTEXT_IMG/$i.jpg" ]; then
        cp "$CONTEXT_IMG/$i.jpg" "$ASSETS_IMG/1783/$i.jpg"
    fi
done

# For vehicle 1780 (VW Golf) - copy images with -3 suffix
for i in {0..37}; do
    if [ -f "$CONTEXT_IMG/$i-3.jpg" ]; then
        cp "$CONTEXT_IMG/$i-3.jpg" "$ASSETS_IMG/1780/$i.jpg"
    elif [ -f "$CONTEXT_IMG/$i.jpg" ]; then
        cp "$CONTEXT_IMG/$i.jpg" "$ASSETS_IMG/1780/$i.jpg"
    fi
done

# For remaining vehicles, use a mix of available images
for vid in 1779 1777 1776 1774 1773; do
    count=0
    for img in "$CONTEXT_IMG"/*.jpg; do
        if [ $count -lt 30 ]; then
            cp "$img" "$ASSETS_IMG/$vid/$count.jpg" 2>/dev/null
            count=$((count + 1))
        fi
    done
    echo "Populated $vid with $count images"
done

echo ""
echo "Image setup complete!"
echo ""
echo "Summary:"
for vid in "${VEHICLE_IDS[@]}"; do
    count=$(ls -1 "$ASSETS_IMG/$vid"/*.jpg 2>/dev/null | wc -l)
    echo "  Vehicle $vid: $count images"
done

echo ""
echo "Done! You can now access the website."
