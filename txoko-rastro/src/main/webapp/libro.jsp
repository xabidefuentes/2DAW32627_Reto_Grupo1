<%@ page contentType="text/html;charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<%@ taglib prefix="fmt" uri="jakarta.tags.fmt" %>
<%@ taglib prefix="t" tagdir="/WEB-INF/tags" %>
<%@ include file="/WEB-INF/jspf/datos-ejemplo.jspf" %>
<%-- Sin ?id se muestra el primero --%>
<c:set var="id" value="${empty param.id ? '1' : param.id}"/>
<c:forEach var="x" items="${libros}">
    <c:if test="${x.id.toString() == id}"><c:set var="l" value="${x}"/></c:if>
</c:forEach>
<t:pagina titulo="${empty l ? 'Libro no encontrado' : l.titulo}">
    <c:choose>
        <c:when test="${empty l}">
            <div class="vacio"><h1>Ese libro no está en El Rastro</h1><p><a href="catalogo.jsp">Volver al catálogo</a></p></div>
        </c:when>
        <c:otherwise>
            <p class="pequeno"><a href="catalogo.jsp">El Rastro</a> › ${l.categoria} › <c:out value="${l.titulo}"/></p>
            <div class="dos">
                <div><div class="portada portada-grande" style="background:${l.color}"><c:out value="${l.titulo}"/></div></div>
                <div>
                    <span class="estado">${l.estado}</span>
                    <h1 class="titulo-ficha"><c:out value="${l.titulo}"/></h1>
                    <p class="sl"><c:out value="${l.autor}"/> · Editorial <c:out value="${l.editorial}"/> · ISBN ${l.isbn}</p>
                    <p class="precio-g"><fmt:formatNumber value="${l.precio}" pattern="#,##0.00 €"/></p>
                    <p class="${l.vendido ? 'sl' : 'ok'}">${l.vendido ? 'Vendido' : 'Disponible'}</p>
                    <div class="botones separados">
                        <c:choose>
                            <c:when test="${l.vendido}"><span class="btn btn-secundario agotado">Agotado</span></c:when>
                            <c:when test="${l.enCarrito}"><a class="btn btn-secundario" href="carrito.jsp">Ya está en tu carrito</a></c:when>
                            <c:otherwise><a class="btn btn-rastro" href="carrito.jsp">Añadir al carrito</a></c:otherwise>
                        </c:choose>
                        <a class="btn btn-secundario" href="${initParam.txokoUrl}">Preguntar al vendedor</a>
                    </div>
                    <div class="tarjeta"><h2>Descripción</h2><p><c:out value="${l.descripcion}"/></p></div>
                    <div class="tarjeta vendedor">
                        <span class="avatar">${l.vendedor.substring(0, 2).toUpperCase()}</span>
                        <div class="crece"><strong>Vendido por @${l.vendedor}</strong><div class="sl">Miembro de Txoko</div></div>
                        <a class="btn btn-secundario btn-pequeno" href="${initParam.txokoUrl}">Ver perfil en Txoko</a>
                    </div>
                </div>
            </div>
        </c:otherwise>
    </c:choose>
</t:pagina>
