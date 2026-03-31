--phpMyAdmin

SELECT *
FROM orders
WHERE dateCreate >= NOW() - INTERVAL 3 DAY
ORDER BY dateCreate DESC;
--Upit vraca sve redove iz tabele orders gde je dateCreate u poslednja 3 dana u odnosu na trenutni datum i vreme, to je ovo NOW(). Rezultate sortiram tako da najnovije porudzbine budu prve preko ORDER BY dateCreate DESC.

SELECT 
  o.id AS order_id,
  o.value AS total_value,
  u.firstname,
  u.lastname
FROM orders o
JOIN users u ON u.id = o.userId
ORDER BY o.dateCreate DESC;
--JOIN-uje orders i users preko o.userId = u.id da bi uz svaku porudzbinu prikazao ko je porucio. Vraca id porudzbine, ukupnu vrednost porudzbine, ime i prezime korisnika. Sortira porudzbine od najnovije ka najstarijoj isto ORDER BY.

SELECT
  u.id,
  u.firstname,
  u.lastname,
  COUNT(o.id) AS total_orders
FROM users u
LEFT JOIN orders o ON o.userId = u.id
GROUP BY u.id, u.firstname, u.lastname
ORDER BY total_orders DESC;
--Krece od users i radi LEFT JOIN sa orders da bi prikazao i korisnike koji nemaju nijednu porudzbinu, count je njima 0. Grupisanjem po korisniku preko GROUP BY racuna koliko porudzbina svaki korisnik ima (brojimo ih preko COUNT). Rezultate sortira po broju porudzbina opadajuce.

SELECT AVG(items_cnt) AS avg_products_per_order
FROM (
  SELECT orderId, COUNT(*) AS items_cnt
  FROM order_items
  GROUP BY orderId
) n;
--Unutrasnji upit prvo za svaku porudzbinu racuna koliko ima stavki u order_items, broji ih preko COUNT(*) po orderId. Spoljasnji upit zatim racuna prosek tih brojeva AVG, sto predstavlja prosecan broj stavki ili proizvoda po porudzbini. Alias n je naziv privremene tabele, moze da bude bilo sta.

SELECT
  p.id,
  p.name,
  COUNT(*) AS sold_count
FROM order_items oi
JOIN products p ON p.id = oi.productId
GROUP BY p.id, p.name
ORDER BY sold_count DESC
LIMIT 3;
--Spajam order_items i products preko productId da bih za svaku stavku znao kom proizvodu pripada. Grupisanjem po proizvodu i brojanjem stavki dobija se koliko puta je proizvod prodat (koliko puta se pojavio u porudzbinama). Sortira opadajuće i uzima prva 3 proizvoda preko LIMIT i stavljamo koliko nam je trazeno, 3.

SELECT DISTINCT
  u.id,
  u.firstname,
  u.lastname
FROM users u
JOIN orders o ON o.userId = u.id
WHERE o.value > (SELECT AVG(value) FROM orders);
--Prvo se u podupitu izracuna prosecna vrednost porudzbine iz orders preko (SELECT AVG(value)). A onda se uzmu porudzbine cija je vrednost veca od tog proseka i spoje sa korisnicima da se dobije ko su ti korisnici. DISTINCT osigurava da se isti korisnik ne ponovi vise puta ako ima vise takvih porudzbina.