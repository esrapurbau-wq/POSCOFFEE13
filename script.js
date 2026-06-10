import http from 'k6/http';

export const options = {
  vus: 20,
  duration: '30s',
};

export default function () {
  http.get('https://boxing-trapped-trapezoid.ngrok-free.dev');
}