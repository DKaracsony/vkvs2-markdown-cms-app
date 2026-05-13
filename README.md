# Markdown CMS

## Popis aplikácie

Táto aplikácia pracuje s Markdown súbormi (`.md`).

Používateľ môže:
- vytvárať nové Markdown súbory
- ukladať obsah do `.md` súborov
- zobrazovať uložené Markdown súbory

Pri štarte aplikácie InitContainer:
- vytvorí priečinok `/app/content`
- vytvorí počiatočný súbor `welcome.md`

Dáta sa ukladajú do perzistentného Kubernetes úložiska.

---

## Build Docker image

```bash
docker build -t dawekka/exam-app:latest .
```

## Push image na DockerHub

```bash
docker push dawekka/exam-app:latest
```

## Nasadenie do Kubernetes

```bash
kubectl apply -f config/k8s/
```

## Kontrola komponentov

```bash
kubectl get all -n exam-david-karacsony

kubectl get pvc -n exam-david-karacsony

kubectl get configmap -n exam-david-karacsony
```

## Testovanie aplikácie

Aplikácia bude dostupná na:

```text
http://localhost:30082
```

Po otvorení stránky:
- sa zobrazí počiatočný Markdown súbor
- je možné vytvárať nové `.md` súbory
- uložené súbory zostanú zachované aj po reštarte podu

## Použité Kubernetes komponenty

- Namespace
- ConfigMap
- PersistentVolume
- PersistentVolumeClaim
- Deployment
- InitContainer
- Service typu NodePort