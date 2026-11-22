<div wire:poll.10s="check"
     x-data="{
        beep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                [0, 0.28].forEach(t => {
                    const osc = ctx.createOscillator(), gain = ctx.createGain();
                    osc.frequency.value = 880; gain.gain.value = 0.15;
                    osc.connect(gain); gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + t); osc.stop(ctx.currentTime + t + 0.2);
                });
            } catch (e) {}
        }
     }"
     x-on:ovia-new-order.window="beep()"></div>