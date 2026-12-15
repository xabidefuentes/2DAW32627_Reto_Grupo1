<%@ page contentType="text/html;charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<%@ taglib prefix="fmt" uri="jakarta.tags.fmt" %>
<%@ taglib prefix="t" tagdir="/WEB-INF/tags" %>
<%@ include file="/WEB-INF/jspf/datos-ejemplo.jspf" %>
<t:pagina titulo="Confirmar compra">
    <h1>Confirmar compra</h1>
    <ol class="pasos"><li>1 · Carrito</li><li aria-current="step">2 · Confirmar compra</li><li>3 · Pedido realizado</li></ol>
    <div class="tres">
        <div>
            <div class="tarjeta">
                <h2>Revisa tu pedido</h2>
                <c:forEach var="l" items="${carrito}">
                    <div class="fila"><span><c:out value="${l.titulo}"/> · <c:out value="${l.autor}"/></span><strong><fmt:formatNumber value="${l.precio}" pattern="#,##0.00 €"/></strong></div>
                </c:forEach>
            </div>
            <div class="tarjeta">
                <h2>Entrega y pago</h2>
                <p class="nota">Proyecto académico: la compra se simula, no se realiza ningún pago real. El comprador y el vendedor se pondrían de acuerdo por mensaje en Txoko.</p>
            </div>
        </div>
        <aside class="tarjeta">
            <h2>Total</h2>
            <div class="fila"><span>Libros</span><span><fmt:formatNumber value="${total}" pattern="#,##0.00 €"/></span></div>
            <div class="fila"><strong>Total</strong><strong><fmt:formatNumber value="${total}" pattern="#,##0.00 €"/></strong></div>
            <form action="mis-compras.jsp?nuevo=1" method="post"><button class="btn btn-rastro btn-bloque" type="submit">Confirmar pedido</button></form>
            <a class="btn btn-secundario btn-bloque" href="carrito.jsp">Volver al carrito</a>
        </aside>
    </div>
</t:pagina>
