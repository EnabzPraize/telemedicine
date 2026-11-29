let localStream;
let peerConnection;

let roomId;
const config = {
    iceServers: [{ urls: "stun:stun.l.google.com:19302" }]
};

async function joinRoom() {
    roomId = document.getElementById("roomId").value;

    if (!roomId) {
        alert("Enter Room ID");
        return;
    }

    localStream = await navigator.mediaDevices.getUserMedia({
        video: true,
        audio: true
    });

    document.getElementById("localVideo").srcObject = localStream;

    await createPeerConnection();

    // Create offer
    const offer = await peerConnection.createOffer();
    await peerConnection.setLocalDescription(offer);

    sendSignal({
        type: "offer",
        offer: offer,
        room: roomId
    });
}

async function createPeerConnection() {
    peerConnection = new RTCPeerConnection(config);

    localStream.getTracks().forEach(track => {
        peerConnection.addTrack(track, localStream);
    });

    peerConnection.ontrack = (event) => {
        document.getElementById("remoteVideo").srcObject = event.streams[0];
    };

    peerConnection.onicecandidate = (event) => {
        if (event.candidate) {
            sendSignal({
                type: "candidate",
                candidate: event.candidate,
                room: roomId
            });
        }
    };

    listenForSignals();
}

function sendSignal(data) {
    fetch("signal.php", {
        method: "POST",
        body: JSON.stringify(data)
    });
}

async function listenForSignals() {
    setInterval(async () => {
        const res = await fetch("signal.php?room=" + roomId);
        const data = await res.json();

        if (!data) return;

        if (data.type === "offer" && !peerConnection.currentRemoteDescription) {
            await peerConnection.setRemoteDescription(new RTCSessionDescription(data.offer));

            const answer = await peerConnection.createAnswer();
            await peerConnection.setLocalDescription(answer);

            sendSignal({
                type: "answer",
                answer: answer,
                room: roomId
            });
        }

        if (data.type === "answer") {
            await peerConnection.setRemoteDescription(new RTCSessionDescription(data.answer));
        }

        if (data.type === "candidate") {
            try {
                await peerConnection.addIceCandidate(new RTCIceCandidate(data.candidate));
            } catch (e) {}
        }

    }, 2000);
}

function toggleAudio() {
    localStream.getAudioTracks()[0].enabled =
        !localStream.getAudioTracks()[0].enabled;
}

function toggleVideo() {
    localStream.getVideoTracks()[0].enabled =
        !localStream.getVideoTracks()[0].enabled;
}

function endCall() {
    peerConnection.close();
    location.reload();
}