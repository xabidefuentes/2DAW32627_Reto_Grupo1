<%@ page contentType="text/html;charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<%@ taglib prefix="fmt" uri="jakarta.tags.fmt" %>
<%@ taglib prefix="t" tagdir="/WEB-INF/tags" %>
<%@ include file="/WEB-INF/jspf/datos-ejemplo.jspf" %>
<t:pagina titulo="Carrito">
    <h1>Tu carrito</h1>
    <ol class="pasos"><li aria-current="step">1 · Carrito</li><li>2 · Confirmar compra</li><li>3 · Pedido realizado</li></ol>
    <div class="tres">
        <div class="tarjeta">
            <c:forEach var="l" items="${carrito}">
                <div class="fila">
                    <div class="art">
                        <div class="mini" style="background:${l.color}"></div>
                        <div>
                            <a href="libro.jsp?id=${l.id}"><strong><c:out value="${l.titulo}"/></strong></a>
                            <div class="sl"><c:out value="${l.autor}"/> · ${l.estado}</div>
                            <div class="sl">Vendedor: @${l.vendedor}</div>
                        </div>
                    </div>
                    <div class="derecha"><strong><fmt:formatNumber value="${l.precio}" pattern="#,##0.00 €"/></strong><br><a href="carrito.jsp">Quitar</a></div>
                </div>
            </c:forEach>
        </div>
        <aside class="tarjeta">
            <h2>Resumen</h2>
            <div class="fila"><span>${carrito.size()} libros</span><strong><fmt:formatNumber value="${total}" pattern="#,##0.00 €"/></strong></div>
            <div class="fila"><span>Total</span><strong class="total"><fmt:formatNumber value="${total}" pattern="#,##0.00 €"/></strong></div>
            <a class="btn btn-rastro btn-bloque" href="confirmar.jsp">Continuar con la compra</a>
            <a class="btn btn-secundario btn-bloque" href="catalogo.jsp">Seguir mirando</a>
            <p class="pequeno">Cada libro es único: solo se puede comprar una unidad.</p>
        </aside>
    </div>
</t:pagina>
