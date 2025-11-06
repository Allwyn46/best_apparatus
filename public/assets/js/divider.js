const imagess = document.querySelector('.imagess');
const overlay = document.querySelector('.overlay');
const divider = document.querySelector('.divider');
const handle = document.querySelector('.handle');

let isDragging = false;

// Function to move the divider
function moveDivider(e) {
    const imagessWidth = imagess.offsetWidth;
    const positionX = e.pageX - imagess.getBoundingClientRect().left; // Get the mouse position relative to the image container
    const positionPercent = (positionX / imagessWidth) * 100;

    // Ensure the position percentage is between 0 and 100
    if (positionPercent >= 0 && positionPercent <= 100) {
        overlay.style.width = `${positionPercent}%`; // Adjust overlay width
        divider.style.left = `${positionPercent}%`; // Move divider
        handle.style.left = `calc(${positionPercent}% - 10px)`; // Adjust handle position
    }
}

// Start dragging on mousedown
handle.addEventListener('mousedown', () => {
    isDragging = true;
});

// Stop dragging on mouseup
document.addEventListener('mouseup', () => {
    isDragging = false;
});

// Move divider only when dragging
document.addEventListener('mousemove', (e) => {
    if (isDragging) {
        moveDivider(e);
    }
});

// Handle touch events for mobile
handle.addEventListener('touchstart', (e) => {
    isDragging = true;
    e.preventDefault(); // Prevent default touch behavior
});

document.addEventListener('touchend', () => {
    isDragging = false;
});

document.addEventListener('touchmove', (e) => {
    if (isDragging) {
        moveDivider(e.touches[0]);
    }
});